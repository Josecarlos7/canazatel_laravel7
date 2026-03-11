<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Sucursal;
use App\Solicitud;
use App\SolicitudMaterial;
use App\Material;
use Auth;
use Session;
use Carbon\Carbon;

class SolicitudController extends Controller
{
    public function index(){
        if (Auth::user()->ID_SUC=='') {
           $sucursales=Sucursal::get(); 
        }else{
            $sucursales=Sucursal::where('ID_SUC',Auth::user()->ID_SUC)->get();
        }
    	$materiales=Material::get();
    	return view('solicitud.index',compact('sucursales','materiales'));
    }

    public function solicitudes($id_suc){
    	$sucursal=Sucursal::find($id_suc);
    	$solicitudes=Solicitud::with('detalles')->where('ID_SUC',$id_suc)->get();
    	echo view('solicitud.parcial.solicitudes',compact('sucursal','solicitudes'))->render();
    }

    public function store(Request $request){
    	$solicitud=new Solicitud;
    	$solicitud->ID_SUC=$request->id_suc;
    	$solicitud->ID_USU=Auth::user()->ID_USU;
    	$solicitud->FEC_SOL=Carbon::now()->format('Y-m-d');
    	$solicitud->HOR_SOL=Carbon::now()->format('H:i:s');
    	$solicitud->DES_SOL=$request->des_sol;
    	$solicitud->save();

    	for ($i=0; $i < count($request->input('id_mat')) ; $i++) { 
            if ($request->input('cant_sm.'.$i)!='0') {
        		$sm=new SolicitudMaterial;
        		$sm->ID_SOL=$solicitud->ID_SOL;
        		$sm->ID_MAT=$request->input('id_mat.'.$i);
        		$sm->CANT_SM=$request->input('cant_sm.'.$i);
        		$sm->save();

                $material=Material::find($request->input('id_mat.'.$i));
                $material->STK_MAT=$material->STK_MAT - $request->input('cant_sm.'.$i);
                $material->save();
            }
    	}

    	Session::flash('exito','Solicitud registrada');
        mi_log('REGISTRO','Registro solicitud');
    	return redirect()->back();
    }

    public function atender($id_sol){
        $solicitud=Solicitud::with('detalles')
        ->join('sucursal','sucursal.ID_SUC','=','solicitud.ID_SUC')
        ->join('users','users.ID_USU','=','solicitud.ID_USU')
        ->where('ID_SOL',$id_sol)
        ->first();
        $materiales=Material::get();
        return view('solicitud.atender', compact('solicitud','materiales'));
    }

    public function enviar(Request $request){
        $solicitud=Solicitud::find($request->id_sol);
        SolicitudMaterial::where('ID_SOL',$request->id_sol)->delete();

        $solicitud->RESP_SOL=$request->resp_sol;
        $solicitud->ID_USU_RSP=Auth::user()->ID_USU;
        $solicitud->FEC_RESP=Carbon::now()->format('Y-m-d');
        $solicitud->HOR_RESP=Carbon::now()->format('H:i:s');
        $solicitud->EST_SOL=$request->est_sol;
        $solicitud->save();

        for ($i=0; $i < count($request->input('id_mat')) ; $i++) { 
            $sm=new SolicitudMaterial;
            $sm->ID_SOL=$solicitud->ID_SOL;
            $sm->ID_MAT=$request->input('id_mat.'.$i);
            $sm->CANT_SM=$request->input('cant_sm.'.$i);
            $sm->save();
        }
        Session::flash('exito','Solicitud enviada');
        return redirect('/solicitud');
    }

    public function recepcion(Request $request){
        $solicitud=Solicitud::find($request->id_sol);
        $solicitud->RESP_REC=$request->resp_rec;
        $solicitud->ID_USU_REC=Auth::user()->ID_USU;
        $solicitud->FEC_REC=Carbon::now()->format('Y-m-d');
        $solicitud->HOR_REC=Carbon::now()->format('H:i:s');
        $solicitud->EST_SOL='RECIBIDO';
        $solicitud->save();
        Session::flash('exito','Solicitud recibida');
        return redirect()->back();
    }

    public function elimina(Request $request){
        $detalles=SolicitudMaterial::where('ID_SOL',$request->id_sol)->get();
        foreach ($detalles as $detalle) {
            $material=Material::find($detalle->ID_MAT);
            $material->STK_MAT=$material->STK_MAT + $detalle->CANT_SM;
            $material->save();
        }
        Solicitud::where('ID_SOL',$request->id_sol)->where('EST_SOL','PENDIENTE')->delete();
        Session::flash('exito','Solicitud eliminada');
        return redirect()->back();
    }
}
