<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Canal;
use Carbon\Carbon;
use Session;

class CanalController extends Controller
{
    public function index(){
    	$canales=Canal::get();
    	return view('canal.index',compact('canales'));
    }

    public function store(Request $request){
        $v=Canal::validationStore($request);
        if ($v) {return redirect()->back()->with('error',$v)->withInput();}

    	$canal=new Canal; 
    	$canal->NOM_CAN=$request->nom_can; 
    	//$canal->NRO_CAN=$request->nro_can; 

    	if ($request->img_can!='') {
            $imagen = $request->file('img_can');
            $extension = $request->file('img_can')->extension();
            $direccion=$imagen->storeAs('img/IMG_CANALES','CAN-'.Carbon::now()->format('Y-m-d_H-i-s').'.'.$extension,'mi_public');
    		$canal->IMG_CAN=$direccion; 
        }

    	//$canal->NRO_DECO=$request->nro_deco; 
    	//$canal->NRO_TJTA=$request->nro_tjta; 
    	$canal->EMP_CAN=$request->emp_can; 
    	$canal->NAC_CAN=$request->nac_can; 
    	$canal->save();
    	Session::flash('exito','Canal registrado exitosamente');
        mi_log('REGISTRO','Registro canal '.$canal->NOM_CAN);
        return redirect()->back(); 
    }

    public function actualiza(Request $request){
        $canal=Canal::find($request->id_can); 
        $canal->NOM_CAN=$request->nom_can; 
        //$canal->NRO_CAN=$request->nro_can; 

        if ($request->img_can!='') {
            $imagen = $request->file('img_can');
            $extension = $request->file('img_can')->extension();
            $direccion=$imagen->storeAs('img/IMG_CANALES','CAN-'.Carbon::now()->format('Y-m-d_H-i-s').'.'.$extension,'mi_public');
            $canal->IMG_CAN=$direccion; 
        }

        //$canal->NRO_DECO=$request->nro_deco; 
        //$canal->NRO_TJTA=$request->nro_tjta; 
        $canal->EMP_CAN=$request->emp_can; 
        $canal->NAC_CAN=$request->nac_can; 
        $canal->save();
        Session::flash('exito','Canal editado exitosamente');
        mi_log('MODIFICO','Modifico canal '.$canal->NOM_CAN);
        return redirect()->back(); 
    }
}
