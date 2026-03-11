<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Sucursal;
use Spatie\Permission\Models\Role;
use Auth;
use Session;

class UsuarioController extends Controller
{
    public function index(){
        $activos=User::with('roles')->with('sucursal')->where('EST_USU',1)->where('ID_USU','<>',1)->get();
    	$inactivos=User::with('roles')->where('EST_USU',0)->get();
        $roles=Role::orderBy('name','asc')->where('id','<>',4)->get();
    	$sucursales=Sucursal::get();
    	return view('usuario.index',compact('activos','inactivos','roles','sucursales'));
    }

    public function store(Request $request){
        $v=User::validationStore($request);
        if ($v) {return redirect()->back()->with('error',$v)->withInput();}
        
    	$usuario=new User;
    	$usuario->NOM_USU=$request->nom_usu;
    	$usuario->PAT_USU=$request->pat_usu;
    	$usuario->MAT_USU=$request->mat_usu;
    	$usuario->CI_USU=$request->ci_usu;
    	$usuario->EXP_USU=$request->exp_usu;
    	$usuario->email=$request->email;
    	$usuario->password=bcrypt($request->password);
        if ($request->id_suc) {
            $usuario->ID_SUC=$request->id_suc;
        }
    	$usuario->save();

    	$rol=Role::find($request->id_rol);
    	$usuario->assignRole($rol);
    	Session::flash('exito','Usuario registrado');
        mi_log('REGISTRO','Registro usuario '.$usuario->NOM_USU.' '.$usuario->PAT_USU);
    	return redirect()->back();
    }

    public function actualiza(Request $request){
        if ($request->id_usu==1) {
            Session::flash('error','No puede editar a este usuario');
            return redirect()->back();
        }
        $usuario=User::find($request->id_usu);
        $usuario->NOM_USU=$request->nom_usu;
        $usuario->PAT_USU=$request->pat_usu;
        $usuario->MAT_USU=$request->mat_usu;
        $usuario->CI_USU=$request->ci_usu;
        $usuario->EXP_USU=$request->exp_usu;
        $usuario->email=$request->email;
        if ($request->password) {
            $usuario->password=bcrypt($request->password);
        }
        if ($request->id_suc) {
            $usuario->ID_SUC=$request->id_suc;
        }
        if ($request->id_rol==1) {
            $usuario->ID_SUC=NULL;
        }
        $usuario->save();
        $usuario->syncRoles();
        $rol=Role::find($request->id_rol);
        $usuario->assignRole($rol);
        Session::flash('exito','Usuario editado');
        mi_log('MODIFICACION','Modifico usuario '.$usuario->NOM_USU.' '.$usuario->PAT_USU);
        return redirect()->back();
    }

    public function elimina(Request $request){
        if ($request->id_usu==1) {
            Session::flash('error','No puede eliminar a este usuario');
            return redirect()->back();
        }
        $usuario=User::find($request->id_usu);
        $usuario->EST_USU=0;
        $usuario->save();
        Session::flash('exito','USUARIO inhabilitado exitosamente');
        mi_log('BAJA','Dio de baja a usuario '.$usuario->NOM_USU.' '.$usuario->PAT_USU);
        return redirect()->back();
    }

    public function reactiva(Request $request){
        $usuario=User::find($request->id_usu);
        $usuario->EST_USU=1;
        $usuario->save();
        Session::flash('exito','USUARIO reactivado exitosamente');
        mi_log('REACTIVA','Reactivo a usuario '.$usuario->NOM_USU.' '.$usuario->PAT_USU);
        return redirect()->back();
    }
}
