@extends('layouts.master')
@section('cliente','active')
@section('title','CLIENTES REGISTRADOS EN EL SISTEMA')
@section('content')

<div class="nav-tabs-custom">
	<ul class="nav nav-tabs">
		@foreach ($sucursales as $index=>$sucursal)
		<li class="{{$index==0?'active':''}}" onclick="clientes({{$sucursal->ID_SUC}})"><a href="#sucursal_{{$sucursal->ID_SUC}}" data-toggle="tab">{{$sucursal->NOM_SUC}}</a></li>
		@endforeach
	</ul>
	<div class="tab-content">
		@foreach ($sucursales as $index=>$sucursal)
		<div class="tab-pane {{$index==0?'active':''}}" id="sucursal_{{$sucursal->ID_SUC}}">
			<div id="div_sucursal_{{$sucursal->ID_SUC}}"></div>
		</div>
		@endforeach
	</div>
</div>
<!-- INICIO MODAL NUEVO -->
<div class="modal fade" id="modalCliente">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title" id="titulo"></h4>
			</div>
			
		</div>
	</div>
</div>
<!-- FIN MODAL NUEVO -->
<!-- INICIO MODAL ELIMINA -->
<div class="modal fade" id="modalElimina" >
	<div class="modal-dialog modal-lg" >
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">INHABILITAR CLIENTE</h4>
			</div>
			<form id="form_elimina">
			@csrf		
			<div class="modal-body">
				<input type="hidden" name="id_cli" id="id_cli">
				<div class="row text-center">
					<div class="alert alert-danger text-center"><h2>¿ESTA SEGURO QUE DESEA INHABILITAR AL CLIENTE SELECCIONADO?</h2></div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default pull-left" data-dismiss="modal"><i class="fa fa-times"></i> Cerrar</button>
				<button type="button" class="btn btn-danger" id="btn_elimina" onclick="eliminaCliente();"><i class="fa fa-check"></i> Inhabilitar Cliente</button>
			</div>
			</form>
		</div>
	</div>
</div>
<!-- FIN MODAL ELIMINA -->
<!-- INICIO MODAL ACTIVA -->
<div class="modal fade" id="modalActiva" >
	<div class="modal-dialog modal-lg" >
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">ACTIVAR CLIENTE</h4>
			</div>
			<form id="form_activa">
			@csrf		
			<div class="modal-body">
				<input type="hidden" name="id_cli" id="id_cli">
				<div class="row text-center">
					<div class="alert alert-success text-center"><h2>¿ESTA SEGURO QUE DESEA ACTIVAR AL CLIENTE SELECCIONADO?</h2></div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default pull-left" data-dismiss="modal"><i class="fa fa-times"></i> Cerrar</button>
				<button type="button" class="btn btn-success" id="btn_activa" onclick="activaCliente();"><i class="fa fa-check"></i> Activar Cliente</button>
			</div>
			</form>
		</div>
	</div>
</div>
<!-- FIN MODAL ACTIVA -->
@endsection
@section('js')
<script type="text/javascript">
	$(document).ready(function(){
		var primero={!! json_encode($sucursales->toArray()) !!};
		clientes(primero[0].ID_SUC);
	});

	function clientes(id_suc){
		$.ajax({
			url:"{{url('clientes/sucursal/')}}"+'/'+id_suc,
			dataType:'HTML',
			beforeSend: function(){$('#div_sucursal_'+id_suc).html('<h4 class="text-center text-muted"><i class="fa fa-spinner fa-pulse"></i> CARGANDO...</h4>')},
			success: function(data){
				$('#div_sucursal_'+id_suc).html(data);
			},
			error: function(data){
				console.log(data);
			}
		});
	}
</script>
<script type="text/javascript">
	function modalElimina(id_cli){
		$('#form_elimina #id_cli').val(id_cli);
		$('#modalElimina').modal('show');
	}

	function eliminaCliente(){
		$.ajax({
			url:"{{route('cliente.elimina')}}",
			headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
			dataType:'JSON',
			type:'POST',
			data:$('#form_elimina').serialize(),
			beforeSend: function(){$('#btn_elimina').html('<i class="fa fa-spinner fa-pulse"></i> Procesando...').attr('disabled',true)},
			success: function(data){
				success_message('Cliente Inhabilitado');
				$('#btn_elimina').html('<i class="fa fa-check"></i> Inhabilitar Cliente').attr('disabled',false);
				$('#modalElimina').modal('hide');
				clientes(data);
			},
			error: function(data, text, message){
				console.log(data);
				$('#btn_elimina').html('<i class="fa fa-check"></i> Inhabilitar Cliente').attr('disabled',false);
				if (data.status && data.status==500) {
					error_message(JSON.parse(data.responseText));  
				}else{
					error_message('Algo salio mal, Refresque el navegador e intentelo nuevamente');
				}
				
			}
		});
	}
</script>
<script type="text/javascript">
	function modalActiva(id_cli){
		$('#form_activa #id_cli').val(id_cli);
		$('#modalActiva').modal('show');
	}

	function activaCliente(){
		$.ajax({
			url:"{{route('cliente.activa')}}",
			headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
			dataType:'JSON',
			type:'POST',
			data:$('#form_activa').serialize(),
			beforeSend: function(){$('#btn_activa').html('<i class="fa fa-spinner fa-pulse"></i> Procesando...').attr('disabled',true)},
			success: function(data){
				success_message('Cliente Reactivado exitosamente');
				$('#btn_activa').html('<i class="fa fa-check"></i> Activa Cliente').attr('disabled',false);
				$('#modalActiva').modal('hide');
				clientes(data);
			},
			error: function(data, text, message){
				console.log(data);
				$('#btn_activa').html('<i class="fa fa-check"></i> Activa Cliente').attr('disabled',false);
				if (data.status && data.status==500) {
					error_message(JSON.parse(data.responseText));  
				}else{
					error_message('Algo salio mal, Refresque el navegador e intentelo nuevamente');
				}
				
			}
		});
	}
</script>

@endsection