<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Plan;
use App\Canal;
use App\PlanCanal;
use CArbon\Carbon;
use Session;

class PlanController extends Controller
{
    public function index(){
    	$planes=Plan::with('canales')->get();
    	$canales=Canal::get();
    	return view('plan.index',compact('planes','canales'));
    }

    public function store(Request $request){
        $v=Plan::validationStore($request);
        if ($v) {return redirect()->back()->with('error',$v)->withInput();}

    	$plan=new Plan;
    	$plan->NOM_PLAN=$request->nom_plan;
        $plan->TIPO_PLAN=$request->tipo_plan;
        $plan->PRE_INST=$request->pre_inst;
        $plan->PRE_PTS_INST_XTR=$request->pre_pts_inst_xtr;
        $plan->PRE_PTS_XTR=$request->pre_pts_xtr;
        $plan->PRE_PTS_XTR_SOL=$request->pre_pts_xtr_sol;
        $plan->PRE_MENS=$request->pre_mens;
        $plan->save();
        Session::flash('exito','Plan creado exitosamente');
        mi_log('REGISTRO','Registro plan '.$plan->NOM_PLAN);
        return redirect()->back();
    }

    public function actualiza(Request $request){
        $plan=Plan::find($request->id_plan);
        $plan->NOM_PLAN=$request->nom_plan;
        $plan->TIPO_PLAN=$request->tipo_plan;
        $plan->PRE_INST=$request->pre_inst;
        $plan->PRE_PTS_INST_XTR=$request->pre_pts_inst_xtr;
        $plan->PRE_PTS_XTR=$request->pre_pts_xtr;
        $plan->PRE_PTS_XTR_SOL=$request->pre_pts_xtr_sol;
        $plan->PRE_MENS=$request->pre_mens;
        $plan->save();
        Session::flash('exito','Plan editado exitosamente');
        mi_log('MODIFICO','Modifico plan '.$plan->NOM_PLAN);
        return redirect()->back();
    }

    public function planCanales($id_plan){
    	//$canales=PlanCanal::where('ID_PLAN',$id_plan)->get();
    	$canales=Canal::get();
    	echo view('plan.parcial.planCanales', compact('canales','id_plan'))->render();
    }

    public function asignaCanales(Request $request){
    	PlanCanal::where('ID_PLAN',$request->id_plan)->delete();
    	if ($request->input('ch_')!='') {
	    	for ($i=0; $i < count($request->input('ch_')) ; $i++) { 
	    		$plancanal=new PlanCanal;
	    		$plancanal->ID_PLAN=$request->id_plan;
	    		$plancanal->ID_CAN=$request->input('ch_.'.$i);
	    		$plancanal->save();
	    	}
    	}
    	Session::flash('exito','Canales asignados exitosamente');
    	return redirect()->back();
    }
}
