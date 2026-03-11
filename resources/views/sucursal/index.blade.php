@extends('layouts.master')
@section('sucursal','active')
@section('title','SUCURSALES REGISTRADAS')
@section('content')
<div class="box box-primary">
	<div class="box-header with-border">
		<h3 class="box-title">SUCURSALES REGISTRADAS</h3>
	</div>
	<div class="box-body">
		<a class="btn btn-success" href="{{url('sucursal/nuevo')}}"  ><i class="fa fa-plus"></i> NUEVA SUCURSAL</a>
		<div class="table-responsive">
			<table class="table table-hover table-striped table-bordered table-sm datatable">
				<thead>
					<tr class="bg-gray">
						<th>#</th>
						<th>SUCURSAL</th>
						<th>INICALES</th>
						<th>LOCALIDAD</th>
						<th>PLANES</th>
						<th>ACCIONES</th>
					</tr>
				</thead>
				<tbody>
					@foreach ($sucursales as $numero=>$sucursal)
					<tr>
						<td>{{$numero+1}}</td>
						<td>{{$sucursal->NOM_SUC}}</td>
						<td>{{$sucursal->ABR_SUC}}</td>
						<td>{{$sucursal->NOM_LOC}}</td>
						<td>
							@foreach ($sucursal->planes as $plan)
							<span class="badge bg-blue">{{$plan->NOM_PLAN}}</span>
							@endforeach
						</td>
						<td>
							<a href="{{url('sucursal/edita/'.$sucursal->ID_SUC)}}" class="btn btn-sm btn-warning" ><i class="fa fa-pencil"></i></a>
						</td>
					</tr>
					@endforeach
				</tbody>
			</table>
		</div>
	</div>
</div>
<!-- INICIO MODAL NUEVO -->
<div class="modal fade" id="modalNuevo">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">Nueva sucursal</h4>
			</div>
			<form action="{{url('/sucursal')}}" method="POST" data-parsley-validate id="nuevo">
				@csrf
				<div class="modal-body">
					<div class="row ">
						<div class="form-group col-md-6">
							<label for="nom_suc" class="form-label">NOMBRE DE LA SUCURSAL:</label>
							<input type="text" class="form-control may" name="nom_suc" placeholder="Ingrese el nombre de la sucrusal" required>
						</div>
						<div class="form-group col-md-6">
							<label for="nom_suc" class="form-label">LOCALIDAD:</label>
							<select class="form-control" name="id_loc" required>
								@foreach($localidades as $localidad)
								<option value="{{$localidad->ID_LOC}}">{{$localidad->NOM_LOC}}</option>
								@endforeach
							</select>
						</div>
						<div class="form-group col-md-6">
							<label for="nom_suc" class="form-label">PLANES:</label>
							<select class="select2" data-dropdown-css-class="select2-purple" name="id_plan[]" id="id_plan"  multiple="multiple" data-placeholder="Seleccione un plan" style="width: 100%;" required>
								@foreach($planes as $plan)
								<option value="{{$plan->ID_PLAN}}">{{$plan->NOM_PLAN}}</option>
								@endforeach
							</select>
						</div>
						<div class="form-group col-md-6">
							<label for="dir_suc" class="form-label">DIRECCION DE LA SUCURSAL:</label>
							<input type="text" class="form-control may" name="dir_suc" placeholder="Ingrese la direccion de la sucursal" required>
							<input type="hidden" name="lat_suc" id="lat_suc" value="">
							<input type="hidden" name="lng_suc" id="lng_suc" value="">
						</div>
						<div class="col-md-12 ">
							<div style="width: 100%; height: 300px;" id="map"></div>
						</div>	
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary pull-left" data-dismiss="modal"><i class="fa fa-times"></i> Cerrar</button>
					<button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Registrar localidad</button>
				</div>
			</form>
		</div>
	</div>
</div>
<!-- FIN MODAL NUEVO -->
<!-- INICIO MODAL EDITA -->
<div class="modal fade" id="modalEdita">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">Editar sucursal</h4>
			</div>
			<form action="{{route('sucursal.update')}}" method="POST" data-parsley-validate id="update">
				@csrf
				<input type="hidden" name="id_suc" id="id_suc" value="">
				<div class="modal-body">
					<div class="row ">
						<div class="form-group col-md-6">
							<label for="nom_suc" class="form-label">NOMBRE DE LA SUCURSAL:</label>
							<input type="text" class="form-control may" name="nom_suc" id="nom_suc" placeholder="Ingrese el nombre de la sucursal" required>
						</div>
						<div class="form-group col-md-6">
							<label for="nom_suc" class="form-label">LOCALIDAD:</label>
							<select class="form-control" name="id_loc" id="id_loc" required>
								@foreach($localidades as $localidad)
								<option value="{{$localidad->ID_LOC}}">{{$localidad->NOM_LOC}}</option>
								@endforeach
							</select>
						</div>
						<div class="form-group col-md-6">
							<label for="nom_suc" class="form-label">PLANES:</label>
							<select class="select2" data-dropdown-css-class="select2-purple" name="id_plan[]" id="id_plan"  multiple="multiple" data-placeholder="Seleccione un plan" style="width: 100%;" required>
								@foreach($planes as $plan)
								<option value="{{$plan->ID_PLAN}}">{{$plan->NOM_PLAN}}</option>
								@endforeach
							</select>
						</div>
						<div class="form-group col-md-6">
							<label for="dir_suc" class="form-label">DIRECCION DE LA SUCURSAL:</label>
							<input type="text" class="form-control may" name="dir_suc" id="dir_suc" placeholder="Ingrese la direccion de la sucursal" required>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary pull-left" data-dismiss="modal"><i class="fa fa-times"></i> Cerrar</button>
					<button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Editar localidad</button>
				</div>
			</form>
		</div>
	</div>
</div>
<!-- FIN MODAL EDITA -->
@endsection
@section('js')
<script type="text/javascript">
	$('#nuevo #id_plan').select2();
	$(document).ready(function(){
		var planes ={!! json_encode($planes->toArray()) !!};
		data=[];
		planes.forEach(function(plan){
			data.push({'id':plan.ID_PLAN, 'text':plan.NOM_PLAN});
		});
		$('#update #id_plan').select2({data:data});
		data=[];
		planes.forEach(function(plan){
			data.push(plan.ID_PLAN);
		});
	});	
	


	function edita(sucursal, planes){
		data=[];
		planes.forEach(function(plan){
			data.push(plan.ID_PLAN);
		});
		$('#update #id_suc').val(sucursal.ID_SUC);
		$('#update #nom_suc').val(sucursal.NOM_SUC);
		$('#update #id_loc').val(sucursal.ID_LOC);
		$('#update #id_plan').val(data).change();
		$('#update #dir_suc').val(sucursal.DIR_SUC);
		$('#modalEdita').modal('show');
	}
</script>

@endsection