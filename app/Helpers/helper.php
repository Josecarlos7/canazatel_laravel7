<?php 
use Carbon\Carbon;
use App\Contrato;
use App\Log;
use Illuminate\Support\Facades\Auth;

/*
- Ocurre un problema cuando la fecha es un 30 del mes, ya que algunos meses no tienen 30 dias el error hace que por ejemplo desaparezca el mes de febrero en algunos años
- Por eso mejor crar una fecha con el mes y el año
*/
function fecha_primero_mes($fecha){
	$mes=Carbon::parse($fecha)->format('m');
	$año=Carbon::parse($fecha)->format('Y');
	return $año.'-'.$mes.'-01';
}


/*
- Al parecer Carbon agrega dos dias mas cuando es 31 de febrero asi que por eso hago esta funcion
*/
function dia_pago($fecha,$id_con){
	$contrato=Contrato::find($id_con);
	// creamos una fecha
	$dia=Carbon::parse($contrato->FEC_SOL)->format('d');// el dia de la solicitud del contrato
	$mes=Carbon::parse($fecha)->format('m');// el mes de la fecha que queremos calcular
	$año=Carbon::parse($fecha)->format('Y');// el año de la fecha que queremos calcular

	$dia_pago=$año.'-'.$mes.'-'.$dia;//unimos todo

	$nueva_fecha=$dia_pago;
	//Carbon aumenta un dia a una fecha inexistente, asi que preguntamos si es diferente al original
	if (Carbon::createFromFormat('Y-m-d',$dia_pago)->format('Y-m-d') != $dia_pago) {
		//si no existe, sumamos un mes a la fecha y elegimos el primer dia de ese mes
		$nueva_fecha=Carbon::parse($fecha)->addMonth()->startOfMonth()->format('Y-m-d');
	}
	return $nueva_fecha;
}


/*
- Al parecer Carbon agrega dos dias mas cuando es 31 de febrero asi que por eso hago esta funcion
*/
//tambieb se llamaba proxima_fecha
function formato_fecha($fecha, $dia_cbr){
	// creamos una fecha
	$dia=$dia_cbr;// el dia de la solicitud del contrato
	$mes=Carbon::parse($fecha)->format('m');// el mes de la fecha que queremos calcular
	$año=Carbon::parse($fecha)->format('Y');// el año de la fecha que queremos calcular

	$dia_pago=$año.'-'.$mes.'-'.$dia;//unimos todo

	$nueva_fecha=Carbon::parse($dia_pago)->format('Y-m-d');
	
	//Verificamos que la fecha exista, esto debido a que se trato de calcular una fecha en un 30 de febrero, y no existe en todos los años (2023-04-11)
	//if ($nueva_fecha != $dia_pago) {
	//	$nueva_fecha=Carbon::parse($año.'-'.$mes.'-01')->endOfMonth()->format('Y-m-d');
	//}
	//Carbon aumenta un dia a una fecha inexistente, asi que preguntamos si es diferente al original
	if (Carbon::createFromFormat('Y-m-d',$nueva_fecha)->format('Y-m-d') != $nueva_fecha) {
		//si no existe, sumamos un mes a la fecha y elegimos el primer dia de ese mes
		$nueva_fecha=Carbon::parse($fecha)->addMonth()->startOfMonth()->format('Y-m-d');
	}
	return $nueva_fecha;
	//no suma un mes si no es necesario
}


function mi_log($tipo,$descripcion){
	$log= new Log;
	$log->ID_USU=Auth::user()->ID_USU;
	$log->TIPO_LOG=$tipo;
	$log->DES_LOG=$descripcion;
	$log->FEC_LOG=Carbon::now()->format('Y-m-d');
	$log->HOR_LOG=Carbon::now()->format('H:i:s');
	$log->save();
}