@extends('layouts.master')
@section('inicio','active')
@section('title','ERROR')
@section('content')
<div class="alert alert-info text-center">
	<i class="fa fa-info-circle fa-3x"></i>
	<h2>NO PUEDE INGRESAR A ESTA SECCION DEL SSITEMA</h2>
	<p>Contactese con el Administrador si no tiene los permisos</p>
	<a href="{{url('/inicio')}}"><h2><i class="fa fa-home"></i> VOLVER AL INICIO</h2></a>
</div>
@endsection