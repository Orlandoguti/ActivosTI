<?php
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::post('/formulario/store', 'RegistrolabController@storeform');
Route::get('/indexambiente', 'AmbienteController@indexlaboratorios');    
Route::group(['middleware' => ['guest']], function () {
    Route::get('/', 'Auth\LoginController@showLoginForm');
    Route::post('/', )->name('login');
    Route::get('login/google','Auth\LoginController@redirectToGoogle');
    Route::get('login/google/callback','Auth\LoginController@handleGoogleCallback');

    Route::get('/Formulario', function () {
        return view('Formulario');
    });     
});

Route::group(['middleware'=>['auth']],function(){
    
    Route::get('/logout', 'Auth\LoginController@logout')->name('logout');

    Route::get('/main', function () {
        return view('contenido/contenido');
    })->name('main');
   
    Route::group(['middleware' => ['Administrador']], function () {

        /*DASHBOARD*/
        Route::get('/dashboard','DashboardController');
        Route::get('/home','Home1Controller');

        /*CONTACTO*/
        Route::get('/contacto', 'UserController@indexcontacto');
        Route::get('/contacto/pdf', 'ContactoController@pdfContacto')->name('contacto_pdf');

        /*BOLETA DE ACTIVOS*/
        Route::get('/boleta-activos', 'BoletaActivosController@index');
        Route::get('/boleta-activos/listar', 'BoletaActivosController@listar');
        Route::get('/boleta-activos/listar-usuarios', 'BoletaActivosController@listarUsuarios');
        Route::get('/boleta-activos/dispositivos-accesorios/{userId}', 'BoletaActivosController@dispositivosYAccesorios');
        Route::post('/boleta-activos/generar-pdf', 'BoletaActivosController@generarPdf');
        Route::get('/boleta-activos/verificar-sin-asignar', 'BoletaActivosController@verificarDispositivosSinAsignar');
        Route::get('/boleta-activos/estadisticas', 'BoletaActivosController@obtenerEstadisticas');

        /*DISPOSITIVO*/
        Route::get('/dispositivo', 'DispositivoController@index');
        Route::get('/dispositivo/print', 'DispositivoController@indexPrint');
        Route::get('/dispositivo/estadisticas', 'DispositivoController@estadisticas');
        Route::get('/dispositivo/contar-mantenimiento', 'DispositivoController@contarDispositivosMantenimiento');
        Route::post('/generar-pdf-qr-dispositivos', 'DispositivoController@generarPdfQr');
        
        Route::post('/dispositivo/registrar', 'DispositivoController@store');       
        Route::post('/dispositivo/asignar', 'DispositivoController@asignar');
        Route::post('/dispositivo/actualizar', 'DispositivoController@update');        
        Route::post('/dispositivo/verificar-eliminacion-multiple', 'DispositivoController@verificarEliminacionMultiple');
        Route::delete('/dispositivo/eliminar-multiple', 'DispositivoController@eliminarMultiple');
        Route::get('/dispositivo/obtenerCabecera', 'DispositivoController@obtenerCabecera');
        Route::get('/dispositivo/obtenerDetalles', 'DispositivoController@obtenerDetalles');        
        Route::get('/dispositivo/pdf', 'DispositivoController@pdfDispositivo')->name('dispositivo_pdf');

        /*ACCESORIO*/
        Route::get('/accesorio', 'AccesorioController@index');
        Route::post('/accesorio/registrar', 'AccesorioController@store');
        Route::post('/accesorio/asignar', 'AccesorioController@asignar');        
        Route::post('/accesorio/actualizar', 'AccesorioController@update'); 
        Route::delete('/accesorio/eliminar-multiple', 'AccesorioController@eliminarMultiple');
        Route::get('/accesorio/print', 'AccesorioController@indexPrint');
        Route::get('/accesorio/pdf', 'AccesorioController@pdfAccesorio')->name('accesorio_pdf'); 
        Route::post('/accesorio/verificar-codigo', 'AccesorioController@verificarCodigo');
        Route::get('/accesorio/todos-los-codigos', 'AccesorioController@todosLosCodigos');
        
        /*IMPORTACIÓN MASIVA*/
        Route::post('/importacion/procesar', 'ImportacionController@procesar');

        /*BACKUPS*/
        Route::get('/backup', 'BackupController@index');
        Route::get('/backup/usuarios', 'BackupController@usuarios');
        Route::post('/backup/registrar', 'BackupController@store');
        Route::get('/backup/detalle/{id}', 'BackupController@detalle');
        Route::get('/backup/descargar/{id}', 'BackupController@descargar');

        Route::get('/area/selectArea', 'AreaController@selectArea');

        
        Route::get('/categoria', 'CategoriaController@index');
        Route::post('/categoria/registrar', 'CategoriaController@store');
        Route::put('/categoria/actualizar', 'CategoriaController@update');
        Route::put('/categoria/desactivar', 'CategoriaController@desactivar');
        Route::put('/categoria/activar', 'CategoriaController@activar');
        Route::get('/categoria/selectCategoria', 'CategoriaController@selectCategoria');
        Route::get('/categoria/selectCategoria2', 'CategoriaController@selectCategoria2');
    
        Route::get('/estado', 'EstadoController@index');
        Route::post('/estado/registrar', 'EstadoController@store');
        Route::put('/estado/actualizar', 'EstadoController@update');
        Route::put('/estado/desactivar', 'EstadoController@desactivar');
        Route::put('/estado/activar', 'EstadoController@activar');
        Route::get('/estado/selectEstado', 'EstadoController@selectEstado');

        Route::get('/red/selecRed', 'RedController@selectRed');
        
       

        Route::get('/dispositivo/buscardispositivo', 'DispositivoController@buscardispositivo');
        Route::get('/dispositivo/listardispositivo', 'DispositivoController@listardispositivo');        
        Route::get('/dispositivo/listardispositivoVenta', 'DispositivoController@listardispositivoVenta');
        Route::get('/dispositivo/buscardispositivoVenta', 'DispositivoController@buscardispositivoVenta');

        Route::get('/cliente', 'ClienteController@index')->name('cliente.index');
        Route::post('/cliente/registrar', 'ClienteController@store');
        Route::put('/cliente/actualizar', 'ClienteController@update');
        Route::get('/cliente/selectCliente', 'ClienteController@selectCliente');

        Route::get('/cliente/dispositivo/{id}', 'ClienteController@getDispositivo');
        Route::get('/cliente/mantenimiento/{id}', 'ClienteController@getMantenimiento');

        Route::get('/venta', 'VentaController@index');
        Route::get('/venta/num', 'VentaController@num');
        Route::post('/venta/registrar', 'VentaController@store');
        Route::put('/venta/desactivar', 'VentaController@desactivar');
        Route::get('/venta/obtenerCabecera', 'VentaController@obtenerCabecera');
        Route::get('/venta/obtenerDetalles', 'VentaController@obtenerDetalles');
        Route::get('/despacho/pdf/{id}', 'VentaController@pdf')->name('venta_pdf');

        Route::get('/pedido', 'PedidoController@index');
        Route::get('/pedido/num', 'PedidoController@num');
        Route::post('/pedido/registrar', 'HerramientaController@store');
        Route::put('/pedido/desactivar', 'PedidoController@desactivar');
        Route::get('/pedido/obtenerCabecera', 'PedidoController@obtenerCabecera');
        Route::get('/pedido/obtenerDetalles', 'PedidoController@obtenerDetalles');
        Route::get('/pedido/pdf/{id}', 'PedidoController@pdf')->name('pedido_pdf');

        Route::get('/rol', 'RolController@index');
        Route::get('/rol/selectRol', 'RolController@selectRol');
        Route::get('/cargo/selectCargo', 'CargoController@selectCargo');
        Route::get('/area/selectArea', 'AreaController@selectArea');
        Route::get('/interno/selectInterno','InternoController@selectInterno');
        Route::get('/red/selectRed', 'RedController@selectRed');
        Route::get('/persona/selectPersona', 'UserController@selectPersona');
        Route::get('/herramienta/pdf', 'HerramientaController@pdfHerramienta')->name('herramienta_pdf');
        Route::get('/index/herramienta', 'HerramientaController@index');
        Route::get('/index/herramientaver', 'HerramientaController@indexver');
        Route::get('/activo/selectDispositivo', 'DispositivoController@selectDispositivo');
        Route::get('/activo/selectDispositivoMantenimiento', 'DispositivoController@selectDispositivoMantenimiento');
        Route::get('/activo/selectAccesorio', 'AccesorioController@selectAccesorio');
        Route::post('/mantenimiento/registrar', 'MantenimientoController@store');
        Route::get('/mantenimiento/pdf/', 'MantenimientoController@pdfMantenimiento')->name('mantenimiento_pdf');
        Route::get('/mantenimiento/index/', 'MantenimientoController@index');
        Route::get('/mantenimiento/estadisticas', 'MantenimientoController@estadisticas');
        Route::get('/dispositivo/prestamo/', 'DispositivoController@indexprestamo');
        Route::get('/accesorio/prestamo/', 'AccesorioController@indexprestamo');
        Route::get('/prestamo/pdf/', 'IngresoController@pdf')->name('prestamo_pdf');

        

        Route::get('/sistema/selectSistema', 'SistemaController@selectSistema');
        Route::get('/user', 'UserController@index');
        Route::post('/user/registrar', 'UserController@store');
        Route::post('/user/actualizar', 'UserController@update');
        Route::put('/user/desactivar', 'UserController@desactivar');
        Route::put('/user/activar', 'UserController@activar');

        Route::get('/ingreso', 'IngresoController@index');
        Route::get('/ingreso/num', 'IngresoController@num');
        Route::post('/ingreso/registrar', 'IngresoController@store');
        Route::put('/ingreso/desactivar', 'IngresoController@desactivar');
        Route::get('/ingreso/obtenerCabecera', 'IngresoController@obtenerCabecera');
        Route::get('/ingreso/obtenerDetalles', 'IngresoController@obtenerDetalles');
        Route::get('/ingreso/pdf/{id}', 'IngresoController@pdf')->name('ingreso_pdf');

        Route::post('/asignacion/registrar', 'AsignacionController@store');

        Route::get('/mantenimiento', 'MantenimientoController@index');
        Route::get('/mantenimiento/estadisticas', 'MantenimientoController@estadisticas');
        Route::post('/mantenimiento/registrar', 'MantenimientoController@store');
        Route::put('/mantenimiento/actualizar', 'MantenimientoController@update');
        Route::put('/mantenimiento/actualizar-fecha', 'MantenimientoController@actualizarFecha');
        Route::put('/mantenimiento/desactivar', 'MantenimientoController@desactivar');
        Route::put('/mantenimiento/activar', 'MantenimientoController@activar');
        Route::get('/mantenimiento/ver/{id}', 'MantenimientoController@ver');
        Route::get('/mantenimiento/pdf', 'MantenimientoController@pdf');
        Route::get('/mantenimientos/{id}/boleta-conformidad', 'MantenimientoController@boletaConformidadPdf');
        Route::delete('/mantenimiento/eliminar', 'MantenimientoController@destroy');
        Route::get('/dispositivo/proximos-mantenimientos', 'DispositivoController@proximosMantenimientos');
        Route::get('/dispositivo/todos-los-codigos', 'DispositivoController@todosLosCodigos');

        Route::get('/ceco/selectCeco', 'CecoController@selectCeco');
        Route::get('/jerarquia/selectJerarquia', 'JerarquiaController@selectJerarquia');
        Route::get('/cargo/selectCargo', 'CargoController@selectCargo');

        Route::get('/user/{id}/detalles', 'UserController@detalles');
        Route::post('/dispositivo/desactivar', 'DispositivoController@desactivar');
        Route::post('/dispositivo/activar', 'DispositivoController@activar');
        
                // Rutas para editar y eliminar herramienta por idh
        Route::put('/herramienta/editar', 'HerramientaController@editarHerramienta');
        Route::delete('/herramienta/eliminar', 'HerramientaController@eliminarHerramienta');
    });

    Route::get('/usuario/pdf/{id}', [App\Http\Controllers\PDFController::class, 'generarPDFUsuario'])->name('usuario.pdf');
});







