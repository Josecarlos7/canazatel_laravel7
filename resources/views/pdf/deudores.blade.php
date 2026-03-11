<!DOCTYPE html>
<html>
<head>
	<title>LISTA DE DEUDORES</title>
	<style type="text/css">
		@page{
			margin: 0cm;
			margin-top: 1cm;
			margin-bottom: 1cm;
			margin-left: 1cm;
			margin-right: 1cm;
		}
		body {
			font-family: "Helvetica";
			font-size: 9.7px;
			/*color: #676a6c;*/
			color:black;
		}
		.format{
			position: absolute; 
			z-index: 1;
		}
		.principal{
			font-size: 1.8em;
			font-weight: bold;
		}
		.secundario{
			font-size: 1.2em;
			font-weight: bold;
		}
		.medio{
			vertical-align: middle;
		}
		.ch{
			margin-bottom: -8px;
		}
		.ok{
			background-color: black !important; 
			width: 20px;
			margin-left: -2px;
			transform: scale(0.60);
		}
	</style>
</head>
<body>
	<div class="format">
		<h1 style="text-align: center; font-size: 2.5em;">LISTA DE DEUDORES</h1>
		<table style="width: 100%" border="1" cellspacing="0">
			<tr>
				<td style="padding: 10px; text-align: center;">
					<b>SUCURSAL: </b> {{$sucursal->NOM_SUC}}<br>
					<b>FECHA Y HORA DE IMPRESIÓN: </b> {{\Carbon\Carbon::now()->format('Y-m-d').' '.\Carbon\Carbon::now()->format('H:i:s')}}
				</td>
			</tr>
		</table>
		<br>
		
		<table style="width: 100%; text-align: center; " cellspacing="" cellpadding="" border="1">
			<tr style="background-color: #D8D8D8;">
				<th>#</th>
				<th>CODIGO</th>
				<th>CLIENTE</th>
				<th>CI/NIT</th>
				<th>DIRECCION</th>
				<th>TIPO PAGO</th>
				<th>DIAS DEUDA</th>
			</tr>
			@foreach ($deudores as $index=>$deudor)
			<tr>
				<td>{{$index+1}}</td>
				<td>{{$deudor['cod_cli']}}</td>
				<td>{{$deudor['nom_cli'].' '.$deudor['ape_cli']}}</td>
				<td>{{$deudor['ci_cli']}}</td>
				<td>{{$deudor['dir_cli']}}</td>
				<td>{{$deudor['tipo_pago']}}</td>
				<td>{{$deudor['dias_deuda']}} /dias</td>
			</tr>
			@endforeach
		</table>

		
	</div>
</body>
</html>
