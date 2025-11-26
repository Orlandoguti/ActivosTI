<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\User;
use App\Herramienta;
 
class HerramientaController extends Controller
{
    public function index(Request $request)
        {
            if (!$request->ajax()) return redirect('/');

            $buscar = $request->buscar;
            $sede = \Auth::user()->idsede;
            $herramientas = DB::table('herramientas as h')
                ->join('personas as p', 'h.idpersona', '=', 'p.id')
                ->join('sistemas as s', 'h.idsistema', '=', 's.id')
                ->join('users as u', 'h.idusuario', '=', 'u.id')
                ->select('p.id','p.nombre','u.idsede as sede', DB::raw('GROUP_CONCAT(s.nombre SEPARATOR "\n") as sistema'), DB::raw('GROUP_CONCAT(s.acceso_link SEPARATOR "\n") as link'))
                ->where('u.idsede', '=', $sede)
                ->where(function ($query) use ($buscar) {
                    $query->where('p.nombre', 'like', "%$buscar%")
                        ->orWhere('s.nombre', 'like', "%$buscar%")
                        ->orWhere('s.acceso_link', 'like', "%$buscar%");
                })
                ->groupBy('p.id','p.nombre','u.idsede')
                ->paginate(10);

            // Reformatear los datos para que los registros estén uno debajo del otro
            $herramientas->transform(function ($item) {
                $item->sistema = nl2br($item->sistema); // Convierte los saltos de línea a <br>
                return $item;
            });

            return [
                'pagination' => [
                    'total'        => $herramientas->total(),
                    'current_page' => $herramientas->currentPage(),
                    'per_page'     => $herramientas->perPage(),
                    'last_page'    => $herramientas->lastPage(),
                    'from'         => $herramientas->firstItem(),
                    'to'           => $herramientas->lastItem(),
                ],
                'herramientas' => $herramientas
            ];
        }

    public function indexver(Request $request)
        {
            if (!$request->ajax()) return redirect('/');
            $id = $request->input('id'); 
            
            $usuarios = DB::table('herramientas as h')
            ->join('personas as p', 'h.idpersona', '=', 'p.id')
            ->select('p.id','p.nombre')
            ->when($id, function ($query) use ($id) {
                // Aplicar el filtro de grupo solo si se proporciona un grupo
                return $query->where('p.id', $id);
            })
            ->groupBy('p.id','p.nombre')
            ->get();
            
            $herramientas = DB::table('herramientas as h')
                ->join('personas as p', 'h.idpersona', '=', 'p.id')
                ->join('sistemas as s', 'h.idsistema', '=', 's.id')
                ->select('h.id as idh','p.id','p.nombre','s.nombre as sistema','s.acceso_link as link','h.acceso_user as usuario','h.acceso_pass as contraseña')
                ->when($id, function ($query) use ($id) {
                    // Aplicar el filtro de grupo solo si se proporciona un grupo
                    return $query->where('p.id', $id);
                })
                ->get();

            return ['herramientas' => $herramientas,'usuarios' => $usuarios];
        }
        public function pdfHerramienta(Request $request)
        {
            $buscar = $request->buscar;
            $id = $request->input('id'); 
            $sede = \Auth::user()->idsede;
            $herramientas = DB::table('herramientas as h')
                ->join('personas as p', 'h.idpersona', '=', 'p.id')
                ->join('sistemas as s', 'h.idsistema', '=', 's.id')                
                ->join('users as u', 'h.idusuario', '=', 'u.id')
                ->select('p.id','p.nombre', 'u.idsede as sede', 's.nombre as sistema','s.acceso_link as link','h.acceso_user as usuario','h.acceso_pass as contraseña')
                ->where('u.idsede', '=', $sede)
                ->where(function ($query) use ($buscar) {
                    $query->where('p.nombre', 'like', "%$buscar%")
                        ->orWhere('s.nombre', 'like', "%$buscar%")
                        ->orWhere('s.acceso_link', 'like', "%$buscar%");
                })
                ->when($id, function ($query) use ($id) {
                    return $query->where('p.id', $id);
                })
                ->orderBy('p.nombre', 'asc')
                ->get()
                ->groupBy('id'); // Agrupa por ID de persona para facilitar en la vista
        
            $pdf = \PDF::loadView('pdf.herramienta', ['herramientas' => $herramientas]);
            return $pdf->stream('Herramienta.pdf');           
        }
        
    public function obtenerCabecera(Request $request){
        if (!$request->ajax()) return redirect('/');
 
        $id = $request->id;
        $pedido = Pedido::join('categorias','pedidos.idcategoria','=','categorias.id')
        ->join('users','pedidos.idusuario','=','users.id')
        ->select('pedidos.id','pedidos.solicitante','pedidos.serie_comprobante','pedidos.fecha_hora',
        'pedidos.estado','categorias.nombre','users.usuario')
        ->where('pedidos.id','=',$id)
        ->orderBy('pedidos.id', 'desc')->take(1)->get();
         
        return ['pedido' => $pedido];
    }
    public function obtenerDetalles(Request $request){
        if (!$request->ajax()) return redirect('/');
 
        $id = $request->id;
        $detalles = DetallePedido::join('unidads','detalle_pedidos.idunidad','=','unidads.id')
        ->select('detalle_pedidos.producto','detalle_pedidos.cantidad','detalle_pedidos.medida','detalle_pedidos.detallep',
        'unidads.nombre as nombre_unidad')
        ->where('detalle_pedidos.idpedido','=',$id)
        ->orderBy('detalle_pedidos.id', 'desc')->get();
         
        return ['detalles' => $detalles];
    }
    public function pdf(Request $request,$id){
        $pedido = Pedido::join('categorias','pedidos.idcategoria','=','categorias.id')
        ->join('users','pedidos.idusuario','=','users.id')
        ->select('pedidos.id','pedidos.solicitante','pedidos.serie_comprobante','pedidos.fecha_hora',
        'pedidos.estado','categorias.nombre')
        ->where('pedidos.id','=',$id)
        ->orderBy('pedidos.id','desc')->take(1)->get();

        $detalles = DetallePedido::join('unidads','detalle_pedidos.idunidad','=','unidads.id')
        ->select('detalle_pedidos.cantidad','detalle_pedidos.medida','detalle_pedidos.detallep','detalle_pedidos.producto',
        'unidads.nombre as nombre_unidad')
        ->where('detalle_pedidos.idpedido','=',$id)
        ->orderBy('detalle_pedidos.id','desc')->get();

        $numpedido=Pedido::select('id')->where('id',$id)->get();

        $pdf = \PDF::loadView('pdf.pedido',['pedido'=>$pedido,'detalles'=>$detalles]);
        return $pdf->stream('Pedido Nº'.$numpedido[0]->id.':'.$pedido[0]->nombre.'.pdf');

    }
    public function store(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
 
        try{
            DB::beginTransaction();
 
            $mytime= Carbon::now('America/La_Paz');
 
          
 
            $detalles = $request->data;//Array de detalles
            //Recorro todos los elementos
 
            foreach($detalles as $ep=>$det)
            {
                $herramientas = new Herramienta();
                $herramientas->idpersona = $request->idpersona;
                $herramientas->idusuario = Auth::user()->id;
                $herramientas->idsistema = $det['idsistema'];
                $herramientas->acceso_pass = $det['csistema'];
                $herramientas->acceso_user = $det['usistema'];        
                $herramientas->save();
            }       
            
            DB::commit();
        } catch (Exception $e){
            DB::rollBack();
        }
    }

    public function desactivar(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        $pedido = Pedido::findOrFail($request->id);
        $pedido->estado = '0';
        $pedido->save();
    }

    public function editarHerramienta(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        try {
            $herramienta = DB::table('herramientas')->where('id', $request->idh)->first();
            if (!$herramienta) {
                return response()->json(['error' => 'No se encontró la herramienta.'], 404);
            }
            DB::table('herramientas')->where('id', $request->idh)
                ->update([
                    'acceso_user' => $request->usuario,
                    'acceso_pass' => $request->contraseña
                ]);
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al actualizar.'], 500);
        }
    }

    public function eliminarHerramienta(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
        try {
            $herramienta = DB::table('herramientas')->where('id', $request->idh)->first();
            if (!$herramienta) {
                return response()->json(['error' => 'No se encontró la herramienta.'], 404);
            }
            DB::table('herramientas')->where('id', $request->idh)->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar.'], 500);
        }
    }
}