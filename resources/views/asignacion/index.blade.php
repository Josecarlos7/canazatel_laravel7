@extends('layouts.master')
@section('asignacion','active')
@section('title','ASIGNACION DE TECNICOS')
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
<div class="modal fade" id="modalConfirma">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">CONFIRMACIÓN DE ASIGNACIÓN</h4>
			</div>
			<form action="{{url('/localidad')}}" method="POST" data-parsley-validate id="confirma">
				@csrf
				<input type="hidden" name="id_suc" id="id_suc">
				<div class="modal-body">
					<div class="alert alert-danger text-center"><h3>¿ESTA SEGURO QUE DESEA ASIGNAR LOS</h3><span class="badge bg-black" ><h2 id="badge_contador" style="margin:0;"></h2></span> <h3>CLIENTES SELECCIONADOS?</h3></div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary pull-left" data-dismiss="modal"><i class="fa fa-times"></i> Cerrar</button>
					<button type="button" class="btn btn-danger" id="bt_asigna" onclick="asignar();"><i class="fa fa-check"></i> Asignar clientes</button>
				</div>
			</form>
		</div>
	</div>
</div>
<!-- FIN MODAL NUEVO -->
@endsection
@section('js')
<script type="text/javascript">
	$(document).ready(function(){
		var primero={!! json_encode($sucursales->toArray()) !!};
		clientes(primero[0].ID_SUC);
	});

	function clientes(id_suc){
		$.ajax({
			url:"{{url('asignacion/clientes/pendientes/')}}"+'/'+id_suc,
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
	function modalConfirma(id_suc){
		var contador=0;
		$('#form_asignacion_'+id_suc+' .ch').each(function(){
			if ($(this).is(':checked')) {
				contador++;
			}
		})
		if (contador==0) {
			info_message('Debe seleccionar al menos un cliente');
			return false;
		}
		$('#badge_contador').html(contador);
		$('#confirma #id_suc').val(id_suc);
		$('#modalConfirma').modal('show');

	}

	function asignar(){
		var id_suc=$('#confirma #id_suc').val();
		$.ajax({
			url:"{{route('asignacion.asigna')}}",
			headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
			dataType:'JSON',
			type:'POST',
			data:$('#form_asignacion_'+id_suc).serialize(),
			beforeSend: function(){$('#bt_asigna').html('<i class="fa fa-spinner fa-pulse"></i> Procesando...').attr('disabled',true)},
			success: function(data){
				console.log(data);
				success_message('Clientes ASIGNADOS correctamente');
				$('#bt_asigna').html('<i class="fa fa-check"></i> Asignar clientes').attr('disabled',false);
				$('#modalConfirma').modal('hide');
				clientes(data);

			},
			error: function(data, text, message){
				console.log(data);
				$('#bt_asigna').html('<i class="fa fa-check"></i> Asignar clientes').attr('disabled',false);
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