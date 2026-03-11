<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/','WebController@index')->name('inicio');
Route::name('solicitudWeb.store')->post('solicitudWeb/store','SolicitudWebController@store');
Route::name('reclamo.store')->post('reclamo/store','ReclamoController@store');


Auth::routes();
Route::group(['middleware'=>['auth','activo']],function(){
	Route::get('/inicio', 'InicioController@index')->name('inicio');
	Route::get('/error', 'InicioController@error');
	Route::name('usuario.password')->post('usuario/password','InicioController@password');
	//______________________ CONFIGURACIONES
	Route::group(['middleware' => ['permission:CONFIGURACION']], function () {
		Route::resource('configuracion','ConfiguracionController');
	});

	//______________________ USUARIOS
	Route::group(['middleware' => ['permission:USUARIOS']], function () {
		Route::resource('usuario','UsuarioController');
		Route::name('usuario.actualiza')->post('usuario/actualiza','UsuarioController@actualiza');
		Route::name('usuario.elimina')->post('usuario/elimina','UsuarioController@elimina');
		Route::name('usuario.reactiva')->post('usuario/reactiva','UsuarioController@reactiva');
	});

	//______________________ ROLES_PERMISOS
	Route::group(['middleware' => ['permission:ROLES_PERMISOS']], function () {
		Route::resource('rol','RoleController');
		Route::resource('rol','RoleController');
		Route::name('rol.busca')->post('rol/busca','RoleController@busca');
		Route::name('rol.update')->post('rol/update','RoleController@update');
		Route::resource('permiso','PermisoController');
	});

	//______________________ LOCALIDADES
	Route::group(['middleware' => ['permission:LOCALIDADES']], function () {
		Route::resource('localidad','LocalidadController');
		Route::name('localidad.update')->post('localidad/update','LocalidadController@update');
		Route::name('localidad.elimina')->post('localidad/elimina','LocalidadController@elimina');
	});

	//______________________ SUCURSALES
	Route::group(['middleware' => ['permission:SUCURSALES']], function () {
		Route::get('sucursal/nuevo', 'SucursalController@nuevo');
		Route::get('sucursal/edita/{id_suc}', 'SucursalController@edita');
		Route::resource('sucursal','SucursalController');
		Route::name('sucursal.update')->post('sucursal/update','SucursalController@update');
	});

	//______________________ PLANES
	Route::group(['middleware' => ['permission:PLANES']], function () {
		Route::get('plan/plan-canales/{id_plan}', 'PlanController@planCanales');
		Route::name('asigna.canales')->post('asigna/canales','PlanController@asignaCanales');
		Route::name('plan.actualiza')->post('plan/actualiza','PlanController@actualiza');
		Route::resource('plan','PlanController');
	});

	//______________________ CANALES
	Route::group(['middleware' => ['permission:CANALES']], function () {
		Route::name('canal.actualiza')->post('canal/actualiza','CanalController@actualiza');
		Route::resource('canal','CanalController');
	});

	//______________________ CLIENTES
	Route::group(['middleware' => ['permission:CLIENTES']], function () {
		Route::get('clientes/sucursal/{id_suc}', 'ClienteController@clientes');
		Route::get('cliente/nuevo/{id_suc}/{id_sw}', 'ClienteController@nuevo');
		Route::get('cliente/edita/{id_cli}', 'ClienteController@edita');
		Route::get('cliente/pdf/{id_cli}', 'ClienteController@cliente_pdf');
		Route::name('cliente.actualiza')->post('cliente/actualiza','ClienteController@actualiza');
		Route::name('cliente.file')->post('cliente/file','ClienteController@file');
		Route::resource('cliente','ClienteController');

		Route::get('cliente/contrato/pdf/tv/{id_con}', 'ContratoController@pdfTvContrato');
		Route::get('cliente/contrato/pdf/wifi/{id_con}', 'ContratoController@pdfWifiContrato');
		Route::resource('contrato','ContratoController');
		Route::name('contrato.activa')->post('contrato/activa','ContratoController@activa');
		Route::name('contrato.actualiza')->post('contrato/actualiza','ContratoController@actualiza');
		Route::name('contrato.baja')->post('contrato/baja','ContratoController@baja');
		Route::name('contrato.bajaForzosa')->post('contrato/bajaForzosa','ContratoController@bajaForzosa');
		Route::name('contrato.recoge')->post('contrato/recoge','ContratoController@recoge');

		Route::get('cliente/informacion/{id_cli}', 'ClienteController@informacion');
		Route::get('cliente/informacion/historial/{id_cli}', 'ClienteController@historial');
		Route::get('cliente/informacion/actual/{id_cli}', 'ClienteController@actual');

		Route::name('pago.store')->post('pago/store','PagoController@store');
		Route::name('pago.otros')->post('pago/otros','PagoController@otros');
		Route::get('cliente/informacion/calcular/{nro_mes}/{id_con}', 'PagoController@calcular');
		Route::get('cliente/informacion/calcula_dias_cancela/{id_con}', 'PagoController@calcula_dias_cancela');
		Route::get('cliente/informacion/calcula_dias_descuenta/{id_con}', 'PagoController@calcula_dias_descuenta');
		Route::get('cliente/informacion/calcula_puntos_extra/{id_con}', 'PagoController@calcula_puntos_extra');
		Route::get('cliente/informacion/pago/{id_pag}', 'PagoController@pdfPago');
		Route::get('cliente/informacion/pago/recibo/{id_pag}', 'PagoController@pdfRecibo');
		Route::get('cliente/informacion/pago/mensualidad/{id_pd}', 'PagoController@pdfMensualidad');
		Route::get('cliente/informacion/pago/instalacion/recibo/{id_pd}', 'PagoController@pdfReciboInstalacion');
		Route::get('cliente/informacion/pagos/{id_con}', 'ClienteController@pagos');
		Route::get('cliente/informacion/factura/{id_pd}', 'ClienteController@factura');
	});

	//______________________ ELIMINA PAGOS SOLO ADMINS
	Route::group(['middleware' => ['role:ADMINISTRADOR|SUPER_ADMIN|GERENCIA GENERAL']], function () {
		Route::name('pagoDetalle.elimina')->post('pagoDetalle/elimina','PagoController@elimina');
	});

	//______________________ INHABILITA CLIENTES
	Route::group(['middleware' => ['permission:INHABILITA_CLIENTE']], function () {
		Route::name('cliente.elimina')->post('cliente/elimina','ClienteController@elimina');
		Route::name('cliente.activa')->post('cliente/activa','ClienteController@activa');
	});

	//______________________ MATERIALES
	Route::group(['middleware' => ['permission:MATERIALES']], function () {
		Route::name('material.agregaStock')->post('material/agregaStock','MaterialController@agregaStock');
		Route::name('material.actualiza')->post('material/actualiza','MaterialController@actualiza');
		Route::resource('material','MaterialController');
	});

	//______________________ SOLICITUDES
	Route::group(['middleware' => ['permission:SOLICITUDES']], function () {
		Route::get('solicitudes/sucursal/{id_suc}', 'SolicitudController@solicitudes');
		Route::get('solicitud/atender/{id_sol}', 'SolicitudController@atender');
		Route::get('material/buscaMaterial/{id_mat}', 'MaterialController@buscaMaterial');
		Route::name('solicitud.enviar')->post('solicitud/enviar','SolicitudController@enviar');
		Route::name('solicitud.recepcion')->post('solicitud/recepcion','SolicitudController@recepcion');
		Route::name('solicitud.elimina')->post('solicitud/elimina','SolicitudController@elimina');
		Route::resource('solicitud','SolicitudController');
	});

	//______________________ GASTOS
	Route::group(['middleware' => ['permission:GASTOS']], function () {
		Route::get('gastos/sucursal/{id_suc}/{fecha}', 'GastoController@gastos');
		Route::get('gasto/pdf/{id_gas}', 'GastoController@pdfGasto');
		Route::name('gasto.elimina')->post('gasto/elimina','GastoController@elimina');
		Route::resource('gasto','GastoController');
	});

	//______________________ REPORTES
	Route::group(['middleware' => ['permission:REPORTES']], function () {
		Route::name('reporte.ingreso_egreso')->post('reporte/ingreso_egreso','ReporteController@ingreso_egreso');
		Route::get('reporte/pdf/ingreso_egreso_detalle/{tipo}/{id_suc}/{fec_ini}/{fec_fin}/{mes}/{anio_m}/{anio_a}', 'ReporteController@pdf_ingreso_egreso_detalle');
		Route::get('reporte/pdf/ingreso_egreso/{tipo}/{id_suc}/{fec_ini}/{fec_fin}/{mes}/{anio_m}/{anio_a}', 'ReporteController@pdf_ingreso_egreso');

		Route::name('reporte.clientes')->post('reporte/clientes','ReporteController@clientes');
		Route::get('reporte/pdf/clientes/{id_suc}/{tipo}', 'ReporteController@clientes_pdf');
		
		Route::name('reporte.ingresos_egresos_total')->post('reporte/ingresos_egresos_total','ReporteController@ingresos_egresos_total');
		
		Route::name('reporte.mes_ingreso')->post('reporte/mes_ingreso','ReporteController@mes_ingreso');
		Route::name('reporte.puntualesDeudoresBody')->post('reporte/puntualesDeudoresBody','ReporteController@puntualesDeudoresBody');

		Route::get('reporte/pdf/cliente/{id_cli}', 'ReporteController@informacion_pdf');
		
		Route::resource('reporte','ReporteController');
	});

	//______________________ ALERTAS
	Route::group(['middleware' => ['permission:ALERTAS']], function () {
		Route::name('alerta.deudores')->post('alerta/deudores','AlertaController@deudores');
		// Route::get('alerta/sucursal/{id_suc}', 'AlertaController@deudores');
		Route::get('alerta/deudores/{id_suc}', 'AlertaController@pdf_deudores');
		Route::get('alerta/asignados/{id_suc}', 'AlertaController@pdf_asignados');
		Route::resource('alerta','AlertaController');
	});

	//______________________ ASIGNACION
	Route::group(['middleware' => ['permission:ASIGNACIONES']], function () {
		Route::get('asignacion/clientes/pendientes/{id_suc}', 'AsignacionController@clientes_pendientes');
		Route::name('asignacion.asigna')->post('asignacion/asigna','AsignacionController@asigna');
		Route::get('asignacion/pdf/{id_con}', 'AsignacionController@pdf_asignacion');
		Route::get('asignaciones/pdf/{id_suc}', 'AsignacionController@pdf_asignaciones');
		Route::resource('asignacion','AsignacionController');
	});
	//______________________ WEB
	Route::group(['middleware' => ['permission:WEB']], function () {
		Route::get('/solicitudWeb', 'SolicitudWebController@index');
		Route::get('web/solicitudes/{id_suc}', 'SolicitudWebController@solicitudes');


		Route::get('/reclamo', 'ReclamoController@index');
		Route::get('web/reclamos/{id_suc}', 'ReclamoController@reclamos');
		Route::name('reclamo.atender')->post('reclamo/atender','ReclamoController@atender');
	});


		Route::resource('excel','BulkController');
});