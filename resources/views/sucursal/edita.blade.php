@extends('layouts.master')
@section('sucursal','active')
@section('title','EDICION DE SUCURSAL')
@section('content')
<div class="box box-primary">
	<div class="box-header with-border">
		<h3 class="box-title">EDITA SUCURSAL</h3>
	</div>
	<div class="box-body">
		<form action="{{route('sucursal.update')}}" method="POST" data-parsley-validate id="nuevo">
			@csrf
			<input type="hidden" name="id_suc" value="{{$sucursal->ID_SUC}}">
			<div class="row ">
				<div class="form-group col-md-6">
					<label for="nom_suc" class="form-label">NOMBRE DE LA SUCURSAL:</label>
					<input type="text" class="form-control may" name="nom_suc" placeholder="Ingrese el nombre de la sucrusal" value="{{$sucursal->NOM_SUC}}" required>
				</div>
                <div class="form-group col-md-6">
                    <label for="abr_suc" class="form-label">INICIALES:</label>
                    <input type="text" class="form-control may" name="abr_suc" placeholder="Ingrese las iniciales de la sucursal" value="{{$sucursal->ABR_SUC}}" required>
                </div>
				<div class="form-group col-md-6">
					<label for="nom_suc" class="form-label">LOCALIDAD:</label>
					<select class="form-control" name="id_loc" required>
						@foreach($localidades as $localidad)
						<option value="{{$localidad->ID_LOC}}" {{$sucursal->ID_LOC==$localidad->ID_LOC?'selected':''}}>{{$localidad->NOM_LOC}}</option>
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
					<input type="text" class="form-control may" name="dir_suc" placeholder="Ingrese la direccion de la sucursal" value="{{$sucursal->DIR_SUC}}" required>
					<input type="hidden" name="lat_suc" id="lat_suc" value="{{$sucursal->LAT_SUC}}">
					<input type="hidden" name="lng_suc" id="lng_suc" value="{{$sucursal->LNG_SUC}}">
				</div>
				<div class="col-md-12 ">
					<div style="width: 100%; height: 300px;" id="map"></div>
				</div>	
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary pull-left" data-dismiss="modal"><i class="fa fa-times"></i> Cerrar</button>
				<button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Editar Sucursal</button>
			</div>
		</form>
	</div>
</div>
@endsection
@section('js')
<script type="text/javascript">
	$('#nuevo #id_plan').select2();
	$(document).ready(function(){
		var planes ={!! json_encode($sucursal->planes->toArray()) !!};
		data=[];
		planes.forEach(function(plan){
			data.push({'id':plan.ID_PLAN, 'text':plan.NOM_PLAN});
		});
		$('#id_plan').select2({data:data});
		data=[];
		planes.forEach(function(plan){
			data.push(plan.ID_PLAN);
		});
		$('#id_plan').val(data).change();

	});	




</script>
<script type="text/javascript">
	var map;
    @if ($sucursal->LAT_SUC==NULL)
    var ubicacionDefecto = { lat: -16.495720314116124, lng: -68.133516089556 };
    @else
	var ubicacionDefecto = { lat: {{$sucursal->LAT_SUC}}, lng: {{$sucursal->LNG_SUC}} };
    @endif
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
                console.log('erorerererer');
                clearInterval(animationInterval);
                $('.tu_ubicacion').css('background-position', '0px 0px');
            }
        });
    }

    function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
            zoom: 13,
            center: ubicacionDefecto
        });
        var marker = new google.maps.Marker({
            map: map,
            draggable: true,
            animation: google.maps.Animation.DROP,
            title: 'Mi ubicacion',
            position: ubicacionDefecto
        });
        addYourLocationButton(map, marker);
        var geocoder = new google.maps.Geocoder();
        google.maps.event.addListener(marker, 'position_changed', function () {
            var lat = marker.getPosition().lat();
            var lng = marker.getPosition().lng();
            $('#lat_suc').val(lat);
            $('#lng_suc').val(lng);
            geocoder.geocode({ 'latLng': marker.getPosition() }, function (results, status) {
                if (status == google.maps.GeocoderStatus.OK) {
                    console.log(results);
                    var address = results[0]['formatted_address'];
                    var lat = results[0].geometry.location.lat();
                    var lng = results[0].geometry.location.lng();
                    $('#direccion').val(address);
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
@endsection