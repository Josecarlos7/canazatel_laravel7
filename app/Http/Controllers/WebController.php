<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Sucursal;

class WebController extends Controller
{
    public function index(){
    	$sucursales= Sucursal::orderBy('NOM_SUC','ASC')->get();
    	return view('web.index',compact('sucursales'));
    }
}
