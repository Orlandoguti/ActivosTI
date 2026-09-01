<?php

namespace App\Http\Controllers;

use App\Backup;
use App\BackupUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $buscar = $request->buscar;
        $sede = Auth::user()->idsede;

        $backups = Backup::leftJoin('personas as responsable', 'backups.idresponsable', '=', 'responsable.id')
            ->leftJoin('sedes', 'backups.idsede', '=', 'sedes.id')
            ->leftJoin('backup_usuarios', 'backups.id', '=', 'backup_usuarios.idbackup')
            ->where('backups.idsede', '=', $sede)
            ->where(function ($query) use ($buscar) {
                $query->where('backups.fecha_backup', 'LIKE', "%$buscar%")
                    ->orWhere('backups.tipo_backup', 'LIKE', "%$buscar%")
                    ->orWhere('backups.medio_almacenamiento', 'LIKE', "%$buscar%")
                    ->orWhere('backups.estado', 'LIKE', "%$buscar%")
                    ->orWhere('responsable.nombre', 'LIKE', "%$buscar%");
            })
            ->select(
                'backups.*',
                'responsable.nombre as responsable',
                'sedes.nombre as sede',
                DB::raw('COUNT(backup_usuarios.id) as total_usuarios')
            )
            ->groupBy(
                'backups.id',
                'backups.idsede',
                'backups.idresponsable',
                'backups.fecha_backup',
                'backups.tipo_backup',
                'backups.medio_almacenamiento',
                'backups.ruta_ubicacion',
                'backups.tamano_backup',
                'backups.estado',
                'backups.observaciones',
                'backups.created_at',
                'backups.updated_at',
                'responsable.nombre',
                'sedes.nombre'
            )
            ->orderBy('backups.id', 'desc')
            ->paginate(10);

        return [
            'pagination' => [
                'total'        => $backups->total(),
                'current_page' => $backups->currentPage(),
                'per_page'     => $backups->perPage(),
                'last_page'    => $backups->lastPage(),
                'from'         => $backups->firstItem(),
                'to'           => $backups->lastItem(),
            ],
            'backups' => $backups
        ];
    }

    public function usuarios(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        return ['usuarios' => $this->usuariosPorSede()];
    }

    public function store(Request $request)
    {
        if (!$request->ajax()) return redirect('/');

        $request->validate([
            'fecha_backup' => 'required|date',
            'tipo_backup' => 'required|in:COMPLETO,MANUAL',
            'medio_almacenamiento' => 'required|in:LOCAL,NAS,DISCO EXTERNO,ONEDRIVE,GOOGLE DRIVE,SERVIDOR',
            'ruta_ubicacion' => 'required|max:255',
            'observaciones' => 'nullable',
            'usuarios' => 'array',
        ]);

        if ($request->tipo_backup === 'MANUAL' && count($request->usuarios ?? []) === 0) {
            return response()->json(['message' => 'Seleccione al menos un usuario para backup manual.'], 422);
        }

        $tipoBackup = strtoupper($request->tipo_backup);
        $medioAlmacenamiento = strtoupper($request->medio_almacenamiento);

        try {
            DB::beginTransaction();

            $usuarios = $this->usuariosPorSede($tipoBackup === 'MANUAL' ? $request->usuarios : []);

            if ($usuarios->isEmpty()) {
                DB::rollBack();
                return response()->json(['message' => 'No se encontraron usuarios para registrar el backup.'], 422);
            }

            $estadoBackup = 'CORRECTO';

            $backup = Backup::create([
                'idsede' => Auth::user()->idsede,
                'idresponsable' => Auth::id(),
                'fecha_backup' => $request->fecha_backup,
                'tipo_backup' => $tipoBackup,
                'medio_almacenamiento' => $medioAlmacenamiento,
                'ruta_ubicacion' => $request->ruta_ubicacion,
                'tamano_backup' => 'Generando',
                'estado' => $estadoBackup,
                'observaciones' => $request->observaciones,
            ]);

            foreach ($usuarios as $usuario) {
                BackupUsuario::create([
                    'idbackup' => $backup->id,
                    'idpersona' => $usuario->id,
                    'iddispositivo' => $usuario->iddispositivo,
                    'nombre_completo' => $this->truncar($usuario->nombre, 255),
                    'cargo' => $this->truncar($usuario->cargo, 255),
                    'area_departamento' => $this->truncar($usuario->area, 255),
                    'equipo_asignado' => $this->truncar($usuario->equipo_asignado, 65000),
                    'correo_institucional' => $this->truncar($usuario->email, 180),
                    'numero_interno' => $this->truncar($usuario->interno, 50),
                    'estado_backup' => $estadoBackup,
                    'observaciones' => $this->truncar($request->observaciones, 65535),
                ]);
            }

            $archivoGenerado = $this->generarArchivoCsv($backup, $usuarios, $request->ruta_ubicacion);

            $backup->ruta_ubicacion = $archivoGenerado['ubicacion'];
            $backup->tamano_backup = $this->formatearBytes(filesize($archivoGenerado['ruta']));
            $backup->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'No se pudo registrar el backup: ' . $e->getMessage()], 500);
        }
    }

    public function detalle(Request $request, $id)
    {
        if (!$request->ajax()) return redirect('/');

        $backup = Backup::where('idsede', Auth::user()->idsede)->findOrFail($id);
        $usuarios = BackupUsuario::where('idbackup', $backup->id)
            ->orderBy('nombre_completo', 'asc')
            ->get();

        return [
            'backup' => $backup,
            'usuarios' => $usuarios
        ];
    }

    public function descargar($id)
    {
        $backup = Backup::where('idsede', Auth::user()->idsede)->findOrFail($id);
        $ruta = $this->rutaDescarga($backup->ruta_ubicacion);

        if (!$ruta || !is_file($ruta)) {
            abort(404, 'No se encontró el archivo CSV del backup.');
        }

        return response()->download($ruta, basename($ruta), [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function usuariosPorSede($ids = [])
    {
        $query = DB::table('personas')
            ->join('users', 'users.id', '=', 'personas.id')
            ->leftJoin('dispositivos', 'dispositivos.idpersona', '=', 'personas.id')
            ->where('users.idsede', '=', Auth::user()->idsede)
            ->where('users.condicion', '=', 1);

        if (!empty($ids)) {
            $query->whereIn('personas.id', $ids);
        }

        return $query->select(
                'personas.id',
                'personas.nombre',
                'personas.cargo',
                'personas.ceco as area',
                'personas.interno',
                'users.email',
                DB::raw('MIN(dispositivos.id) as iddispositivo'),
                DB::raw("GROUP_CONCAT(CONCAT_WS(' ', dispositivos.codigo, dispositivos.marca, dispositivos.modelo) SEPARATOR ', ') as equipo_asignado")
            )
            ->groupBy(
                'personas.id',
                'personas.nombre',
                'personas.cargo',
                'personas.ceco',
                'personas.interno',
                'users.email'
            )
            ->orderBy('personas.nombre', 'asc')
            ->get();
    }

    private function truncar($valor, $maximo)
    {
        if ($valor === null || $valor === '') {
            return $valor;
        }

        $texto = (string) $valor;

        if (function_exists('mb_strlen') && function_exists('mb_substr')) {
            if (mb_strlen($texto) <= $maximo) {
                return $texto;
            }
            return mb_substr($texto, 0, $maximo);
        }

        if (strlen($texto) <= $maximo) {
            return $texto;
        }

        return substr($texto, 0, $maximo);
    }

    private function generarArchivoCsv($backup, $usuarios, $ruta)
    {
        $rutaArchivo = $this->resolverRutaArchivo($ruta, $backup);
        $carpeta = dirname($rutaArchivo);

        if (!is_dir($carpeta) && !mkdir($carpeta, 0775, true)) {
            $rutaArchivo = $this->resolverRutaPublica($backup);
            $carpeta = dirname($rutaArchivo);

            if (!is_dir($carpeta) && !mkdir($carpeta, 0775, true)) {
                throw new \Exception('No se pudo crear la carpeta public/backups para el archivo CSV.');
            }
        }

        if (!is_writable($carpeta)) {
            $rutaArchivo = $this->resolverRutaPublica($backup);
            $carpeta = dirname($rutaArchivo);

            if (!is_dir($carpeta) && !mkdir($carpeta, 0775, true)) {
                throw new \Exception('No se pudo crear la carpeta public/backups para el archivo CSV.');
            }

            if (!is_writable($carpeta)) {
                throw new \Exception('La carpeta public/backups no tiene permisos de escritura.');
            }
        }

        $archivo = fopen($rutaArchivo, 'w');

        if (!$archivo) {
            throw new \Exception('No se pudo crear el archivo CSV en la ruta indicada.');
        }

        fwrite($archivo, "\xEF\xBB\xBF");
        fputcsv($archivo, [
            'Fecha del backup',
            'Tipo de backup',
            'Medio de almacenamiento',
            'Estado',
            'Nombre completo',
            'Cargo',
            'Area/Departamento',
            'Equipo asignado',
            'Correo institucional',
            'Numero interno',
            'Observaciones'
        ], ';');

        foreach ($usuarios as $usuario) {
            fputcsv($archivo, [
                $backup->fecha_backup,
                $backup->tipo_backup,
                $backup->medio_almacenamiento,
                $backup->estado,
                $usuario->nombre,
                $usuario->cargo,
                $usuario->area,
                $usuario->equipo_asignado ?: 'Sin equipo',
                $usuario->email,
                $usuario->interno,
                $backup->observaciones
            ], ';');
        }

        fclose($archivo);

        return [
            'ruta' => $rutaArchivo,
            'ubicacion' => $this->ubicacionArchivo($rutaArchivo),
        ];
    }

    private function resolverRutaArchivo($ruta, $backup)
    {
        $ruta = rtrim(trim($ruta), "\\/");
        $extension = strtolower(pathinfo($ruta, PATHINFO_EXTENSION));

        if (!$this->esRutaServidorValida($ruta)) {
            return $this->resolverRutaPublica($backup);
        }

        if ($extension === 'csv') {
            return $ruta;
        }

        return $ruta . DIRECTORY_SEPARATOR . $this->nombreArchivoBackup($backup);
    }

    private function resolverRutaPublica($backup)
    {
        return public_path('backups' . DIRECTORY_SEPARATOR . $this->nombreArchivoBackup($backup));
    }

    private function nombreArchivoBackup($backup)
    {
        return 'backup_sede_' . $backup->idsede . '_' . date('Ymd_His') . '_' . $backup->id . '.csv';
    }

    private function esRutaServidorValida($ruta)
    {
        if (!$ruta) {
            return false;
        }

        if (preg_match('/^https?:\/\//i', $ruta)) {
            return false;
        }

        $esWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
        $pareceRutaWindows = preg_match('/^[A-Za-z]:\\\\/', $ruta) || substr($ruta, 0, 2) === '\\\\';

        if (!$esWindows && $pareceRutaWindows) {
            return false;
        }

        return true;
    }

    private function ubicacionArchivo($rutaArchivo)
    {
        $publicBackups = realpath(public_path('backups'));
        $rutaReal = realpath($rutaArchivo);

        if ($publicBackups && $rutaReal && strpos($rutaReal, $publicBackups) === 0) {
            return asset('backups/' . basename($rutaArchivo));
        }

        return $rutaArchivo;
    }

    private function rutaDescarga($ubicacion)
    {
        if (!$ubicacion) {
            return null;
        }

        if (preg_match('/^https?:\/\//i', $ubicacion)) {
            $path = parse_url($ubicacion, PHP_URL_PATH);
            $nombreArchivo = basename($path);

            if ($nombreArchivo) {
                return public_path('backups' . DIRECTORY_SEPARATOR . $nombreArchivo);
            }

            return null;
        }

        return $ubicacion;
    }

    private function formatearBytes($bytes)
    {
        if ($bytes <= 0) {
            return '0 B';
        }

        $unidades = ['B', 'KB', 'MB', 'GB', 'TB'];
        $indice = floor(log($bytes, 1024));
        $valor = $bytes / pow(1024, $indice);

        return number_format($valor, $valor >= 10 ? 1 : 2) . ' ' . $unidades[$indice];
    }
}
