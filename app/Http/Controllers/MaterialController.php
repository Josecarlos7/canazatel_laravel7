<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Material;
use App\MaterialIngreso;
use Session;
use Auth;
use Carbon\Carbon;

class MaterialController extends Controller
{
    public function index(){
    	$materiales=Material::get();
    	return view('material.index', compact('materiales'));
    }

    public function store(Request $request){
        $v=Material::validationStore($request);
        if ($v) {return redirect()->back()->with('error',$v)->withInput();}

        $material=new Material;
        $material->NOM_MAT=$request->nom_mat;
        $material->save();
        Session::flash('exito','Material registrado exitosamente');
        mi_log('REGISTRO','Registro material: '.$material->NOM_MAT);
        return redirect()->back();
    }

    public function actualiza(Request $request){
        $material=Material::find($request->id_mat);
        $material->NOM_MAT=$request->nom_mat;
        $material->save();
        Session::flash('exito','Material editado exitosamente');
        mi_log('MODIFICO','Modifico material: '.$material->NOM_MAT);
        return redirect()->back();
    }

    public function agregaStock(Request $request){
        $material=Material::find($request->id_mat);
        $material->STK_MAT=$material->STK_MAT+$request->cnt_inv;
        $material->save();

        $mi=new MaterialIngreso;
        $mi->ID_USU=Auth::user()->ID_USU;
        $mi->CNT_MI=$request->cnt_inv;
        $mi->FEC_MI=Carbon::now()->format('Y-m-d');
        $mi->HOR_MI=Carbon::now()->format('H:i:s');
        $mi->save();

        Session::flash('exito','Stock actualizado');
        return redirect()->back();
    }

    public function buscaMaterial($id_mat){
        $material=Material::find($id_mat);
        return response()->json($material);
    }
}
