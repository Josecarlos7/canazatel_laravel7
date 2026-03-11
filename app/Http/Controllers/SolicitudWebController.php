<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\SolicitudWeb;
use App\Sucursal;
use Auth;
use Carbon\Carbon;

class SolicitudWebController extends Controller
{
    public function index(){

    	if (Auth::user()->ID_SUC=='') {
    	   $sucursales=Sucursal::get(); 
        }else{
            $sucursales=Sucursal::where('ID_SUC',Auth::user()->ID_SUC)->get();
        }
    	return view('web.solicitud.index',compact('sucursales'));
    }

    public function solicitudes($id_suc){
        $sucursal=Sucursal::find($id_suc);
    	$solicitudes=SolicitudWeb::where('ID_SUC',$id_suc)->orderBy('ID_SW','DESC')->get();
    	return view('web.solicitud.parcial.solicitudes', compact('sucursal','solicitudes'))->render();
    }

    public function store(Request $request){
    	if ($request->lat_cli==null) {
    		return response()->json('Debe escoger una ubicacion en el Mapa porfavor',500);
    	}

    	$reserva=new SolicitudWeb;
    	$reserva->ID_SUC=$request->id_suc;
    	$reserva->NOM_SW=$request->nom_cli;
    	$reserva->APE_SW=$request->ape_cli;
    	$reserva->CI_SW=$request->ci_cli;
    	$reserva->TEL_SW=$request->tel_cli;
    	$reserva->CEL_SW=$request->cel_cli;
    	$reserva->DIR_SW=$request->dir_cli;
    	$reserva->DES_SW=$request->des_dir;
    	$reserva->FEC_SW=Carbon::now()->format('Y-m-d');
    	$reserva->HOR_SW=Carbon::now()->format('H:i:s');
    	$reserva->LAT_SW=$request->lat_cli;
    	$reserva->LNG_SW=$request->lng_cli;
    	$reserva->save();
    	return response()->json(true);

    }
}
