@extends('layouts.master')
@section('cliente','active')
@section('title','EDITA CLIENTE')
@section('content')
<div class="box box-primary">
	<div class="box-header with-border">
		<h3 class="box-title">EDITA CLIENTE</h3>
	</div>
	<div class="box-body">
		<form method="POST" action="{{route('cliente.actualiza')}}" parsley-validate novalidate id="form_cliente">
			@csrf
			{{csrf_field()}}
			<input type="hidden" name="id_cli" value="{{$cliente->ID_CLI}}">
			<div class="modal-body">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group col-md-6">
							<label for="num_cli">CODIGO DEL CLIENTE:</label>
							<input type="hidden" name="cod_ant" value="{{$cliente->COD_CLI}}">
							<input type="text" class="form-control num" id="num_cli" name="num_cli" value="{{$cliente->NUM_CLI}}" placeholder="Ingrese numero del cliente" required>
						</div>	
						<div class="form-group col-md-6">
							<label for="">INICIAL DE SUCURSAL:</label>
							<input type="text" class="form-control" value="-{{$sucursal->ABR_SUC}}" readonly="" disabled="" >
						</div>	
					</div>
					<div class="form-group col-md-6">
						<label for="nom_cli">NOMBRES:</label>
						<input type="text" class="form-control may letras" id="nom_cli" name="nom_cli" value="{{$cliente->NOM_CLI}}" placeholder="Ingrese nombre del cliente" required>
					</div>	
					<div class="form-group col-md-6">
						<label for="ape_cli">APELLIDOS:</label>
						<input type="text" class="form-control may letras" id="ape_cli" name="ape_cli" value="{{$cliente->APE_CLI}}" placeholder="Ingrese apellidos del cliente" required>
					</div>	
					<div class="form-group col-md-6">
						<label for="ci_cli" class="form-label">NRO DE CI / NIT:</label>
						<input type="text" class="form-control may" name="ci_cli" value="{{$cliente->CI_CLI}}" placeholder="Nro Cedula" required >
						{{-- <div class="form-group col-md-6">
							<label for="exp_cli" class="form-label">EXP:</label>
							<select class="form-control" name="exp_cli" required >
								<option value="LP">LP</option>
								<option value="CBA">CBA</option>
								<option value="SC">SC</option>
								<option value="CH">CH</option>
								<option value="OR">OR</option>
								<option value="PT">PT</option>
								<option value="TJ">TJ</option>
								<option value="BE">BE</option>
								<option value="PD">PD</option>
							</select>
						</div> --}}
					</div>	
					<div class="form-group col-md-6">
						<label for="cel_cli">CELULAR:</label>
						<input type="text" class="form-control" id="cel_cli" name="cel_cli" value="{{$cliente->CEL_CLI}}" placeholder="Celular del cliente" required>
					</div>		
					<div class="form-group col-md-6">
						<label for="tel_cli">TELEFONO:</label>
						<input type="text" class="form-control" id="tel_cli" name="tel_cli" value="{{$cliente->TEL_CLI}}" placeholder="Telefono del cliente">
					</div>	
					
					<div class="form-group col-md-6">
						<label for="">SUCURSAL:</label>
						<input type="text" class="form-control" id="" name="" value="{{$sucursal->NOM_SUC}}" readonly="">
					</div>	
					<div class="form-group col-md-6">
						<label for="dir_cli">DIRECCIÓN:</label>
						<input type="text" class="form-control may" id="dir_cli" name="dir_cli" value="{{$cliente->DIR_CLI}}" placeholder="Dirección del cliente" required>
						<input type="hidden" name="lat_cli" value="{{$cliente->LAT_CLI}}" id="lat_cli" value="">
						<input type="hidden" name="lng_cli" value="{{$cliente->LNG_CLI}}" id="lng_cli" value="">
					</div>	
					<div class="form-group col-md-6">
						<label for="">DESCRIPCION DE LA DIRECCIÓN:</label>
						<textarea class="form-control may" name="des_dir" rows="3">{{$cliente->DES_DIR}}</textarea>
					</div>	

					<h4 class="text-center col-md-12 text-primary">PERSONA DE REFERENCIA</h4>
					<div class="form-group col-md-6">
						<label for="nom_pr">NOMBRE Y APELLIDO:</label>
						<input type="text" class="form-control" id="nom_pr" name="nom_pr" placeholder="Nombres y apellidos de la persona" value="{{$cliente->NOM_PR}}" required>
					</div>
					<div class="form-group col-md-6">
						<label for="ci_pr">CEDULA DE IDENTIDAD:</label>
						<input type="text" class="form-control" id="ci_pr" name="ci_pr" placeholder="Cedula de identidad" value="{{$cliente->CI_PR}}" required>
					</div>
					<div class="form-group col-md-6">
						<label for="cel_pr">CELULAR:</label>
						<input type="text" class="form-control" id="cel_pr" name="cel_pr" placeholder="Celular" value="{{$cliente->CEL_PR}}" required>
					</div>

					<div class="col-md-12 row bg-warning" style="margin-bottom: 20px;">
						<h4 class="text-center text-danger">REQUISITOS</h4>
						<div class="col-md-4">
							<div class="checkbox"><label><input type="checkbox" name="fot_ci" {{$cliente->FOT_CI=='SI'?'checked':''}} value="SI"><b>FOTOCOPIA DE CARNET</b></label></div>
						</div>
						<div class="col-md-4">
							<div class="checkbox"><label><input type="checkbox" name="fot_luz" {{$cliente->FOT_LUZ=='SI'?'checked':''}} value="SI"><b>FOTOCOPIA DE LUZ</b></label></div>
						</div>
						<div class="col-md-4">
							<div class="checkbox"><label><input type="checkbox" name="fot_agu" {{$cliente->FOT_AGU=='SI'?'checked':''}} value="SI"><b>FOTOCOPIA DE AGUA</b></label></div>
						</div>
					</div>
					<div class="col-md-12 row bg-info" style="margin-bottom: 20px;">
						<button class="btn btn-success btn-sm pull-right" type="button" data-toggle="modal" data-target="#modalNuevo"><i class="fa fa-plus"></i> Agregar nuevo archivo</button>
						<h4 class="text-center text-danger">ARCHIVOS</h4>
						<div class="row">
							@foreach ($files as $file)
							<a class="btn btn-app col-md-4" target="_blank" href="{{url($file->URL_FILE)}}">
								<i class="fa fa-file-o"></i><b>{{$file->TIP_FILE}}</b>
							</a>
							
							@endforeach
						</div>
					</div>
					<div class="col-md-12 ">
						<div style="width: 100%; height: 300px;" id="map"></div>
					</div>					
					
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<a href="{{url('/cliente')}}" class="btn btn-secondary pull-left"><i class="fa fa-arrow-left"></i> Volver a sucursales</a>
				<button type="submit" class="btn btn-primary" id="btn_registra" ><i class="fa fa-check"></i> Editar cliente</button>
			</div>
		</form>
	</div>
</div>
<!-- INICIO MODAL CONFIRMACION -->
<div class="modal fade" id="modalConfirma" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
	<div class="modal-dialog modal-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-body text-center">
				<div class="panel panel-green bg-green">
					<div class="panel-body">
						<i class="fa fa-check-circle fa-4x" style="color:white;"></i><h2 style="color:white;">CLIENTE REGISTRADO EXITOSAMENTE</h2>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6"><a href="{{url('/cliente')}}" class="btn btn-secondary btn-block"><i class="fa fa-arrow-left"></i> Volver a sucursales</a></div>
					<div class="col-md-6"><a id="btnPagos" href="" class="btn btn-info btn-block"><i class="fa fa-info-circle"></i> Ir a historial del cliente</a></div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- FIN MODAL CONFIRMACION -->
<!-- INICIO MODAL NUEVO -->
<div class="modal fade" id="modalNuevo">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">Nuevo Archivo</h4>
			</div>
			<form action="{{route('cliente.file')}}" method="POST" data-parsley-validate enctype="multipart/form-data" data-parsley-validate>
				@csrf
				<input type="hidden" name="id_cli" value="{{$cliente->ID_CLI}}">
				<div class="modal-body">
					<div class="row ">
						<div class="form-group col-md-6">
							<label for="exampleInputFile">IMAGEN DEL ARCHIVO:</label>
							<input type="file" id="exampleInputFile" name="img_file" accept="image/*" required>

							<p class="help-block">Ingrese una imagen escaneada de la fotocopia.</p>
						</div>
						<div class="form-group col-md-6">
							<label for="fec_ev">TIPO DE ARCHIVO</label>
							<select class="form-control" name="tip_file" required>
								<option value="FOTOCOPIA DE CARNET">FOTOCOPIA DE CARNET</option>
								<option value="FOTOCOPIA DE LUZ">FOTOCOPIA DE LUZ</option>
								<option value="FOTOCOPIA DE AGUA">FOTOCOPIA DE AGUA</option>
							</select>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary pull-left" data-dismiss="modal"><i class="fa fa-times"></i> Cerrar</button>
					<button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Guardar archivo</button>
				</div>
			</form>
		</div>
	</div>
</div>
<!-- FIN MODAL NUEVO -->
@endsection
@section('js')
<script type="text/javascript">
	var map;
	
	var ubicacionDefecto = { lat: {{$cliente->LAT_CLI}}, lng: {{$cliente->LNG_CLI}} };
	//INICIO MI UBICACION
	function addYourLocationButton(map, marker) 
	{
		
		google.maps.event.addListener(map, 'dragend', function() {
			$('.tu_ubicacion').css('background-position', '0px 0px');
		});
		$(".tu_ubicacion").click(function (e) {

			var imgX = '0';
			var animationInterval = setInterval(function(){
				if(imgX == '-18') imgX = '0';
				else imgX = '-18';
				$('.tu_ubicacion').css('background-position', imgX+'px 0px');
			}, 500);
			if(navigator.geolocation) {
				navigator.geolocation.getCurrentPosition(function(position) {
					var latlng = new google.maps.LatLng(position.coords.latitude, position.coords.longitude);
					marker.setPosition(latlng);
					map.setCenter(latlng);
					clearInterval(animationInterval);
					$('.tu_ubicacion').css('background-position', '-144px 0px');
				});
			}
			else{
				clearInterval(animationInterval);
				$('.tu_ubicacion').css('background-position', '0px 0px');
			}
		});
	}
	//FIN MI UBICACION

	function initMap() {
		map = new google.maps.Map(document.getElementById('map'), {
			zoom: 10,
			center: ubicacionDefecto
		});
		var icon = {
		    url: "{{url('img/pin.png')}}", // url
		    scaledSize: new google.maps.Size(50, 70), // scaled size
		    origin: new google.maps.Point(0,0), // origin
		    anchor: new google.maps.Point(20, 50) // anchor
		};
		var marker = new google.maps.Marker({
			map: map,
			draggable: true,
			animation: google.maps.Animation.DROP,
			title: 'Mi ubicacion',
			position: ubicacionDefecto,
			
		});
		addYourLocationButton(map, marker);
		var geocoder = new google.maps.Geocoder();
		google.maps.event.addListener(marker, 'position_changed', function () {
			var lat = marker.getPosition().lat();
			var lng = marker.getPosition().lng();
			$('#lat_cli').val(lat);
			$('#lng_cli').val(lng);
			geocoder.geocode({ 'latLng': marker.getPosition() }, function (results, status) {
				if (status == google.maps.GeocoderStatus.OK) {
					console.log(results);
					var address = results[0]['formatted_address'];
					var lat = results[0].geometry.location.lat();
					var lng = results[0].geometry.location.lng();
					$('#dir_rep').val(address);
				}
			});
		});
		function toggleBounce() {
			if (marker.getAnimation() !== null) {
				marker.setAnimation(null);
			} else {
				marker.setAnimation(google.maps.Animation.BOUNCE);
			}
		}
	}
	$(document).ready(function(e) {
		initMap();
	}); 

</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyADOvOZ1ysdf-hdsro_vxzKuT4fOR8i9pA&callback=initMap"></script>
<script type="text/javascript">
	/*$('#form_cliente').on("submit",function(ev){
		ev.preventDefault();
		if ($(this).parsley().isValid()) {
			$.ajax({
				url: "{{route('cliente.store')}}",           
				headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
				type: 'POST',   
				dataType:'JSON',         
				data: $('#form_cliente').serialize(),
				beforeSend: function(){
					$('#btn_registra').html('<i class="fa fa-spinner fa-pulse"></i> Registrando...').prop('disabled',true);
				},
				success: function(data){
					console.log(data);
					success_message('Cliente registrado exitosamente');
					$('#btn_registra').html('<i class="fa fa-check"></i>  CLIENTE REGISTRADO').prop('disabled',true);
					$('#btnPagos').attr('href',"{{url('cliente/informacion/')}}"+"/"+data.ID_CLI);
					$('#modalConfirma').modal('show');
				},
				error: function(data, text, message){
					console.log(data);
					if (data.status && data.status==500) {
						error_message(JSON.parse(data.responseText));  
					}else{
						error_message('Algo salio mal, Refresque el navegador e intentelo nuevamente');
					}
					$('#btn_registra').html('<i class="fa fa-check"></i>  Registrar cliente').prop('disabled',false);
				}
			});
		}
		return false;
	});*/
</script>
@endsection