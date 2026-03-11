<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Sucursal;
use App\Localidad;
use App\SucursalPlan;
use App\Plan;
use Session;

class SucursalController extends Controller
{
    public function index(){
    	$planes=Plan::get();
    	$localidades=Localidad::get();
    	$sucursales=Sucursal::with('planes')->join('localidad','localidad.ID_LOC','=','sucursal.ID_LOC')->get();
    	return view('sucursal.index',compact('sucursales','planes','localidades'));
    }

    public function nuevo(){
        $planes=Plan::get();
        $localidades=Localidad::get();
        return view('sucursal.nuevo',compact('planes','localidades'));
    }

    public function edita($id_suc){
        $sucursal=Sucursal::where('ID_SUC',$id_suc)->with('planes')->join('localidad','localidad.ID_LOC','=','sucursal.ID_LOC')->first();
        $planes=Plan::get();
        $localidades=Localidad::get();
        return view('sucursal.edita',compact('sucursal','planes','localidades'));
    }

    public function store(Request $request){
        $v=Sucursal::validationStore($request);
        if ($v) {return redirect()->back()->with('error',$v)->withInput();}

    	$sucursal=new Sucursal;
    	$sucursal->ID_LOC=$request->id_loc;
        $sucursal->NOM_SUC=$request->nom_suc;
    	$sucursal->ABR_SUC=$request->abr_suc;
        $sucursal->DIR_SUC=$request->dir_suc;
        $sucursal->LAT_SUC=$request->lat_suc;
    	$sucursal->LNG_SUC=$request->lng_suc;
    	$sucursal->save();
    	if (isset($request->id_plan)) {
    		for ($i=0; $i <count($request->input('id_plan')) ; $i++) { 
                $sp=new SucursalPlan;
                $sp->ID_SUC=$sucursal->ID_SUC;
                $sp->ID_PLAN=$request->input('id_plan.'.$i);
                $sp->save();
    		}
        }
    	Session::flash('exito','Sucursal creada exitosamente');
        mi_log('REGISTRO','Registro sucursal '.$sucursal->NOM_SUC);
        return redirect('/sucursal');
    }

    public function update(Request $request){
        $sucursal=Sucursal::find($request->id_suc);
        $sucursal->ID_LOC=$request->id_loc;
        $sucursal->NOM_SUC=$request->nom_suc;
        $sucursal->ABR_SUC=$request->abr_suc;
        $sucursal->DIR_SUC=$request->dir_suc;
        $sucursal->LAT_SUC=$request->lat_suc;
        $sucursal->LNG_SUC=$request->lng_suc;
        $sucursal->save();
        SucursalPlan::where('ID_SUC',$request->id_suc)->delete();
        if (isset($request->id_plan)) {
            for ($i=0; $i <count($request->input('id_plan')) ; $i++) { 
                $sp=new SucursalPlan;
                $sp->ID_SUC=$sucursal->ID_SUC;
                $sp->ID_PLAN=$request->input('id_plan.'.$i);
                $sp->save();
            }
        }
        Session::flash('exito','Sucursal actualizada');
        mi_log('MODIFICO','Modifico sucursal '.$sucursal->NOM_SUC);
    	return redirect('/sucursal');
    }
}
