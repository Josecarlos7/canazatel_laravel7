<?php

namespace App\Http\Middleware;

use Closure;
use Auth;
use Session;

class ActivoMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Auth::check()  && Auth::user()->EST_USU == 0) {
            // usuario con sesión iniciada pero inactivo
            // invalidamos su sesión
            Auth::logout();
            // redireccionamos a donde queremos
            Session::flash('mensaje','USTED NO PUEDE INGRESAR AL SISTEMA, CONTACTESE CON EL ADMINISTRADOR');
            return redirect('/login');
        }else{
            return $next($request);
        }
    }
}
