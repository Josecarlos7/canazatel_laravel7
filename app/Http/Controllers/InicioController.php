<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use Auth;
use Illuminate\Support\Facades\Hash;
use Session;

class InicioController extends Controller
{
    public function index(){
    	return view('inicio.index');
    }

    public function error(){
    	return view('layouts.error');
    }

    public function password(Request $request){
        // if (Auth::user()->ID_USU==1) {
        //     Session::flash('error','No puede editar la contraseña de este usuario');
        //     return redirect()->back();
        // }
        $usuario=User::find(Auth::user()->ID_USU);
    	if (!Hash::check($request->password_act,$usuario->password)) {
            Session::flash('error','Error en la contraseña actual');
            return redirect()->back();
        }

        $usuario->password=bcrypt($request->password_new);
        $usuario->save();
        Session::flash('exito','Contraseña cambiada');
        return redirect()->back();
    }
}
