<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Dispositivo;
use App\Accesorio;
use App\User;
use App\Notifications\NotifyAdmin;
use App\Asignacion;
 
class AsignacionController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->ajax()) return redirect('/');
 
        $buscar = $request->buscar;
         
        $herramientas = DB::table('herramientas_tec as h')
        ->join('personas as p', 'h.idpersona', '=', 'p.id')
        ->join('sistemas as s', 'h.idsistema', '=', 's.id')
        ->select('p.nombre', DB::raw('GROUP_CONCAT(s.nombre SEPARATOR " - ") as sistema'), DB::raw('GROUP_CONCAT(s.acceso_link SEPARATOR " - ") as link'))
        ->groupBy('p.nombre')
        ->paginate(10);
               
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
        $persona = Auth::user()->persona->id;
        if (!$request->ajax()) return redirect('/');
        
        try{
            DB::beginTransaction();
 
            $mytime= Carbon::now('America/La_Paz');
 
            $asignaciones = new Asignacion();
            $asignaciones->idpersona = $request->idpersona;
            $asignaciones->detalle = $request->data;
            $asignaciones->save();         
           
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
}