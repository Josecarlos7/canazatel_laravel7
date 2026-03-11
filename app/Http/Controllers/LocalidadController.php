<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Localidad;
use App\Sucursal;
use Session;

class LocalidadController extends Controller
{
    public function index(){
    	$localidades=Localidad::get();
    	return view('localidad.index',compact('localidades'));
    }

    public function store(Request $request){
        $v=Localidad::validationStore($request);
        if ($v) {return redirect()->back()->with('error',$v)->withInput();}

    	$localidad=new Localidad;
    	$localidad->NOM_LOC=$request->nom_loc;
    	$localidad->save();
    	Session::flash('exito','Localidad registrada exitosamente');
        mi_log('REGISTRO','Registro localidad '.$localidad->NOM_LOC);
        return redirect()->back();
    }

    public function update(Request $request){
        $localidad=Localidad::find($request->id_loc);
        $localidad->NOM_LOC=$request->nom_loc;
        $localidad->save();
        Session::flash('exito','Localidad actualizada');
        mi_log('MODIFICO','Modifico localidad '.$localidad->NOM_LOC);
        return redirect()->back();
    }

    public function elimina(Request $request){
        $mensaje='';
        $existe=Sucursal::where('ID_LOC',$request->id_loc)->get();
        if (count($existe)!=0) {
            $mensaje='No puede eliminar esta sucursal porque se encuentra relacionada con las siguientes sucursales: ';
            foreach ($existe as $sucursal) {
                $mensaje.=$sucursal->NOM_SUC.', ';
            }
            Session::flash('alerta', $mensaje);
            return redirect()->back();
        }
        Localidad::where('ID_LOC',$request->id_loc)->delete();
        Session::flash('exito', 'Localidad eliminada');
        mi_log('ELIMINO','Elimino localidad');
        return redirect()->back();
    }
}
