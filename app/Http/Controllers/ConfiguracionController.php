<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Configuracion;
use App\Log;
use Session;

class ConfiguracionController extends Controller
{
    public function index(){
    	$cnf=Configuracion::first();
        $logs=Log::join('users','users.ID_USU','=','log.ID_USU')->get();
    	return view('configuracion.index', compact('cnf','logs'));
    }

    public function store(Request $request){
    	$cnf=Configuracion::first();
        //$cnf->NRO_CONTACTO=$request->nro_contacto;
        $cnf->PRE_RECONEXION=$request->pre_reconexion;
        $cnf->PRE_REPARACION=$request->pre_reparacion;
        $cnf->PRE_TRASLADO_I=$request->pre_traslado_i;
        $cnf->PRE_TRASLADO_E=$request->pre_traslado_e;
        $cnf->PRE_CAMBIO_ONT=$request->pre_cambio_ont;
        $cnf->PRE_CAMBIO_ONT=$request->pre_cambio_ont;
        $cnf->PRE_REPO_CABLE=$request->pre_repo_cable;
        $cnf->PRE_TRAS_INT_SERV=$request->pre_tras_int_serv;
        $cnf->PRE_TRAS_EXT_SERV=$request->pre_tras_ext_serv;
        //$cnf->PRE_TRAS_SERVICIO=$request->pre_tras_servicio;
        $cnf->PRE_REP_GRTS=$request->pre_rep_grts;
    	$cnf->PRE_REC_GRTS=$request->pre_rec_grts;
    	$cnf->save();
    	Session::flash('exito','Configuracion guardada');
        mi_log('MODICACION','Configuracion modificada');
    	return redirect()->back();
    }
}
