<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Session;


class RoleController extends Controller
{
    public function index(){
    	$roles=Role::with('permissions')->orderBy('name','asc')->where('id','<>',4)->get();
    	$permisos=Permission::get();
    	return view('rol.index')->with('roles',$roles)->with('permisos',$permisos);
    }
    public function store(Request $request){
    	$rol=new Role;
    	$rol->display_name=$request->display_name;
    	$rol->save();
    	if (isset($request->permisos)) {
    		foreach ($request->permisos as $permiso) {
	    		$rol->givePermissionTo($permiso);
	    	}
    	}
    	Session::flash('exito','Se registro el ROL exitosamente!');
    	return redirect()->back();
    }

    public function update(Request $request){
        $rol=Role::where('id',$request->id_rol)->first();
        //$rol->display_name=$request->display_name;
        //$rol->save();
        $rol->syncPermissions();// quita todos los permisos asignados
        if (isset($request->permisos)) {
            foreach ($request->permisos as $permiso) {
                $rol->givePermissionTo($permiso);
            }
        }
        Session::flash('exito','El ROL se ACTUALIZO exitosamente!');
        mi_log('MODIFICACION','Modifico rol '.$rol->name);
        return redirect()->back();
    }
}
