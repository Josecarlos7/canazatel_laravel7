@extends('layouts.master')
@section('configuracion','active')
@section('title','CONFIGURACIONES DEL SISTEMA')
@section('content')
<div class="nav-tabs-custom">
	<ul class="nav nav-tabs">
		<li class="active"><a href="#configuraciones" data-toggle="tab">CONFIGURACIONES</a></li>
		<li class=""><a href="#logs" data-toggle="tab">LOG DEL SISTEMA</a></li>
	</ul>
	<div class="tab-content">
		<div class="tab-pane active" id="configuraciones">
			<form action="{{url('/configuracion')}}" method="POST">
			@csrf
			
			<div class="row">
				
				<div class="form-group col-md-4">
					<label>NUMERO DE CONTACTO TECNICO</label>
					<div class="input-group">
					<input type="number" class="form-control" name="nro_contacto" value="{{$cnf->NRO_CONTACTO}}">
					<span class="input-group-addon"><i class="fa fa-phone"></i></span>
					</div>
					<small class="text-danger"><b>Envíe "Join smoke-bright" al +14155238886</b></small>
				</div>
				<div class="form-group col-md-4">
					<label>PRECIO RECONEXION</label>
					<div class="input-group">
					<input type="number" class="form-control" name="pre_reconexion" value="{{$cnf->PRE_RECONEXION}}">
					<span class="input-group-addon">Bs.</span>
					</div>
				</div>
				<div class="form-group col-md-4">
					<label>PRECIO REPARACION</label>
					<div class="input-group">
					<input type="number" class="form-control" name="pre_reparacion" value="{{$cnf->PRE_REPARACION}}">
					<span class="input-group-addon">Bs.</span>
					</div>
				</div>
				<div class="form-group col-md-4">
					<label>PRECIO TRASLADO INTERNO</label>
					<div class="input-group">
					<input type="number" class="form-control" name="pre_traslado_i" value="{{$cnf->PRE_TRASLADO_I}}">
					<span class="input-group-addon">Bs.</span>
					</div>
				</div>
				<div class="form-group col-md-4">
					<label>PRECIO TRASLADO EXTERNO</label>
					<div class="input-group">
					<input type="number" class="form-control" name="pre_traslado_e" value="{{$cnf->PRE_TRASLADO_E}}">
					<span class="input-group-addon">Bs.</span>
					</div>
				</div>
				<div class="form-group col-md-4">
					<label>PRECIO SERVICIO DE CAMBIO DE LA ONT O ONU</label>
					<div class="input-group">
					<input type="number" class="form-control" name="pre_cambio_ont" value="{{$cnf->PRE_CAMBIO_ONT}}">
					<span class="input-group-addon">Bs.</span>
					</div>
				</div>
				<div class="form-group col-md-4">
					<label>PRECIO REPOSICIÓN CABLE</label>
					<div class="input-group">
					<input type="number" class="form-control" name="pre_repo_cable" value="{{$cnf->PRE_REPO_CABLE}}">
					<span class="input-group-addon">Bs.</span>
					</div>
				</div>
				<div class="form-group col-md-4">
					<label>PRECIO TRASLADO INTERNO DE SERVICIO</label>
					<div class="input-group">
					<input type="number" class="form-control" name="pre_tras_int_serv" value="{{$cnf->PRE_TRAS_INT_SERV}}">
					<span class="input-group-addon">Bs.</span>
					</div>
				</div>
				<div class="form-group col-md-4">
					<label>TRASLADO EXTERNO DE SERVICIO</label>
					<div class="input-group">
					<input type="number" class="form-control" name="pre_tras_ext_serv" value="{{$cnf->PRE_TRAS_EXT_SERV}}">
					<span class="input-group-addon">Bs.</span>
					</div>
				</div>
				<div class="form-group col-md-4">
					<label>PRECIO REPARACION GRATIS</label>
					<div class="input-group">
					<input type="number" class="form-control" name="pre_rep_grts" value="{{$cnf->PRE_REP_GRTS}}">
					<span class="input-group-addon">Bs.</span>
					</div>
				</div>
				<div class="form-group col-md-4">
					<label>PRECIO RECONEXION GRATIS</label>
					<div class="input-group">
					<input type="number" class="form-control" name="pre_rec_grts" value="{{$cnf->PRE_REC_GRTS}}">
					<span class="input-group-addon">Bs.</span>
					</div>
				</div>
			</div>
			<div class="text-center">
				<button class="btn btn-success" type="submit"><i class="fa fa-save"></i> GUARDAR CONFIGURACION</button>
			</div>
		</form>
		</div>

		<div class="tab-pane" id="logs">
			<table class="table table-sm table-hover table-bordered table-striped datatable">
			<thead>
				
				<tr>
					<th>#</th>
					<th>USUARIO</th>
					<th>ACCION</th>
					<th>DESCRIPCION</th>
					<th>FECHA|HORA</th>
				</tr>
			</thead>
				<tbody>
				@foreach ($logs as $index=>$log)
				<tr>
					<td>{{$index+1}}</td>
					<td>{{$log->NOM_USU.' '.$log->PAT_USU}}</td>
					<td>{{$log->TIPO_LOG}}</td>
					<td>{{$log->DES_LOG}}</td>
					<td>{{$log->FEC_LOG}} | {{$log->HOR_LOG}}</td>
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
				<h4 class="modal-title">Nueva localidad</h4>
			</div>
			<form action="{{url('/localidad')}}" method="POST" data-parsley-validate>
				@csrf
				<div class="modal-body">
					<div class="row ">
						<div class="form-group col-md-12">
							<label for="nom_loc" class="form-label">NOMBRE DE LA LOCALIDAD:</label>
							<input type="text" class="form-control" name="nom_loc" placeholder="Ingrese el nombre de la localidad" required>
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
@endsection
@section('js')
<script type="text/javascript"></script>
@endsection