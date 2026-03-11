@extends('layouts.master')
@section('','active')
@section('title','')
@section('content')
<div class="box box-primary">
	<div class="box-header with-border">
		<h3 class="box-title">SUBIR EXCEL</h3>
	</div>
	<div class="box-body">
		<form action="{{url('/excel')}}" method="POST" enctype="multipart/form-data" data-parsley-validate id="form_formulario">
			@csrf
			<div class="col-md-6 form-group">
				<label>ARCHIVO EXCEL:</label>
				<input type="file" name="file" id="file" class="form-control" required>
			</div>
			<div class="col-md-6 form-group">
				<label>SUCURSAL:</label>
				<select class="form-control" name="id_suc" required>
					<option disabled="" selected="">-SELECCIONE SUCURSAL-</option>
					@foreach ($sucursales as $sucursal)
					<option value="{{$sucursal->ID_SUC}}">{{$sucursal->NOM_SUC}}</option>
					@endforeach
				</select>
			</div>
			<button class="btn btn-success btn-block" type="submit" id="btn_form"><i class="fa fa-cloud-upload"></i> SUBIR EXCEL</button>
		</form>
	</div>
</div>

@endsection
@section('js')
<script type="text/javascript">
	// $('#form_formulario').on("submit",function(ev){
	// 	ev.preventDefault();
	// 	if ($(this).parsley().isValid()) {
	// 		$('#btn_form').html('<i class="fa fa-spinner fa-pulse"></i> Procesando...').attr('disabled',true);
	// 		$( "#form_formulario" ).submit();
	// 	}else{
	// 		return false;
	// 	}
	// });	

</script>
@endsection