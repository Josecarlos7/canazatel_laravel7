<?php 
namespace App\Traits;

use App\Contrato;
use App\Pago;
use App\PagoDetalle;
use App\Configuracion;
use App\DiasGratis;
use Carbon\Carbon;
use Auth;
use Illuminate\Support\Collection;

trait PrePagoTrait{
	//--------------------- INICIO CALCULAR PREPAGO -----------------
    public function calculoPrePago( $nro_meses, $id_con, $fecha_solicitud ){
        $ultimo=PagoDetalle::join('pago','pago.ID_PAG','=','pago_detalle.ID_PAG')->where('ID_CON',$id_con)->where('MOT_PAG','MENSUALIDAD')->orderBy('pago_detalle.ID_PD','DESC')->first();
        if ($ultimo) {
            //usando helper para calcular la nueva fecha
            $nueva_fecha=fecha_primero_mes($ultimo->ANIO_PD.'-'.$ultimo->NRO_MES.'-01');//armamos la fecha 
            $fecha_inicio_conteo=Carbon::parse($nueva_fecha);
            
        }else{
            //usando helper para calcular nueva fecha
            $nueva_fecha=fecha_primero_mes($fecha_solicitud);
            $fecha_inicio_conteo=Carbon::parse($nueva_fecha)->subMonth();
        }
        return $fecha_inicio_conteo;
    }
	//--------------------- FIN CALCULAR PREPAGO -----------------


	//--------------------- INICIO MENSUALIDAD -----------------
	public function prePagoMensualidad($id_con, $numero_meses){
		$codigo=0;
    	//$contrato=Contrato::where('ID_CON',$id_con)->join('plan','plan.ID_PLAN','=','contrato.ID_PLAN')->first();
    	//$existe=PagoDetalle::orderBy('ID_PD','DESC')->first();
        $contrato=Contrato::where('ID_CON',$id_con)->join('plan','plan.ID_PLAN','=','contrato.ID_PLAN')->join('sucursal','sucursal.ID_SUC','=','contrato.ID_SUC')->first();
        $existe=PagoDetalle::join('pago','pago.ID_PAG','=','pago_detalle.ID_PAG')
        ->join('contrato','contrato.ID_CON','=','pago.ID_CON')
        ->join('sucursal','sucursal.ID_SUC','=','contrato.ID_SUC')
        ->orderBy('pago_detalle.COD_PD','DESC')
        ->where('sucursal.ID_SUC',$contrato->ID_SUC)
        ->first();
    	if ($existe) {
    		$codigo=$existe->COD_PD+1;
    	}

		$ultimo=PagoDetalle::join('pago','pago.ID_PAG','=','pago_detalle.ID_PAG')->where('ID_CON',$id_con)->where('MOT_PAG','MENSUALIDAD')->orderBy('pago_detalle.ID_PD','DESC')->first();
    	if ($ultimo) {
    		//usando helper para calcular la nueva fecha
    		$nueva_fecha=fecha_primero_mes($ultimo->ANIO_PD.'-'.$ultimo->NRO_MES.'-01');//armamos la fecha 
    		$fecha_inicio_conteo=Carbon::parse($nueva_fecha);
    	}else{
    		$contrato=Contrato::where('ID_CON',$id_con)->join('plan','plan.ID_PLAN','=','contrato.ID_PLAN')->first();
    		//usando helper para calcular nueva fecha
    		$nueva_fecha=fecha_primero_mes($contrato->FEC_SOL);
    		$fecha_inicio_conteo=Carbon::parse($nueva_fecha)->subMonth();
    	}

        //$dias_gratis=$this->calculaDiasgratis($numero_meses);
        $dias_gratis=0;
        $pago=new Pago;
        $pago->ID_CON=$id_con;
        $pago->ID_USU=Auth::user()->ID_USU;
        $pago->ID_PLAN=$contrato->ID_PLAN;
        $pago->MOT_PAG='MENSUALIDAD';
        $pago->NRO_MESES=$numero_meses;
        $pago->FEC_PAG=Carbon::now()->format('Y-m-d');
        $pago->HOR_PAG=Carbon::now()->format('H:i:s');
        $pago->DIAS_GRTS=$dias_gratis;
        $pago->save();

    	for ($i = 0; $i < $numero_meses ; $i++) { 
    		$fecha_inicio_conteo=$fecha_inicio_conteo->addMonth();
    		$codigo=$codigo;
    		$detalle=new PagoDetalle;
    		$detalle->ID_PAG=$pago->ID_PAG;
    		$detalle->COD_PD=$codigo;
    		$detalle->NRO_MES=$fecha_inicio_conteo->isoFormat('M');
    		$detalle->MES_PD=strtoupper($fecha_inicio_conteo->isoFormat('MMMM'));
    		$detalle->ANIO_PD=$fecha_inicio_conteo->format('Y');
    		$detalle->MONTO_PD=$contrato->PRE_MENS;
    		$detalle->FEC_PD=Carbon::now()->format('Y-m-d');
    		$detalle->HOR_PD=Carbon::now()->format('H:i:s');
    		$detalle->save();
            if ($i==0) {
            	$inicio=$fecha_inicio_conteo->format('Y-m-d');
            	$final=$fecha_inicio_conteo->addMonth()->format('Y-m-d');
                $pago->MES_INI = $inicio;
                $pago->MES_FIN = $final;
            }
            elseif ($i == $numero_meses-1) {
            	$final=$fecha_inicio_conteo->addMonth()->format('Y-m-d');
                $pago->MES_FIN = $final;
            }
            $proxima_fecha = Carbon::parse(formato_fecha($fecha_inicio_conteo->format('Y-m-d'), $contrato->DIA_CBR))->addMonth()->format('Y-m-d');
    	}
        //Registramos proxima fecha de pago en Pago
        $pago->FEC_PROX=$final;
        $pago->save();
        //Cambiamos la fecha de cobro a una nueva
        $contrato->DIA_CBR=Carbon::parse($proxima_fecha)->addDays($dias_gratis)->isoFormat('D');
        $contrato->save();
    	return $pago;
	}
    //--------------------- FIN MENSUALIDAD -----------------

    //--------------------- INICIO CALCULO DIAS GRATIS -----------------
    // public function calculaDiasgratis($nro_mes){
    //     $rangos=DiasGratis::orderBy('NRO_MESES','asc')->get();
    //     $dias_gratis=0;
    //     foreach ($rangos as $rango) {
    //         if ($nro_mes>=$rango->NRO_MESES) {
    //             $dias_gratis=$rango->NRO_DIAS;        
    //         }
    //     }
    //     return $dias_gratis;
    // }
    //--------------------- FIN CALCULO DIAS GRATIS -----------------

    //--------------------- INICIO CALCULO DEUDAS -----------------
    public function calculaPreDeudas($id_con){
        $contrato=Contrato::find($id_con);
        $fecha_solicitud=$contrato->FEC_SOL;

        $ultimo=PagoDetalle::join('pago','pago.ID_PAG','=','pago_detalle.ID_PAG')->where('ID_CON',$id_con)->where('MOT_PAG','MENSUALIDAD')->orderBy('pago_detalle.ID_PD','DESC')->first();
        if ($ultimo) {
            //usando helper para calcular la nueva fecha
            $nueva_fecha=fecha_primero_mes($ultimo->ANIO_PD.'-'.$ultimo->NRO_MES.'-01');//armamos la fecha 
            $fecha_inicio_conteo=Carbon::parse($nueva_fecha)->addMonth();//SE LE AUMENTA UN MES
            
        }else{
            //usando helper para calcular nueva fecha
            $nueva_fecha=fecha_primero_mes($fecha_solicitud);
            $fecha_inicio_conteo=Carbon::parse($nueva_fecha);//NO SE LE AUMENTA UN MES
        }
        $actual=Carbon::now()->addMonth()->format('Y-m-d');//LE AUMENTAMOS UN MES PORQUE SI NO NO CONTRARA AL MES ACTUAL, SINO HASTA EL PROXIMO PRIMERO DEL MES
        $diferencia=$fecha_inicio_conteo->diffInMonths($actual);
        $deudas=collect([]);
        //preguntamos si la fecha es menor a la actual, porq si es mayor tambien contrara y mostrara como si debiera
        if ($fecha_inicio_conteo < $actual) {
            for ($i=0; $i < $diferencia ; $i++) {
                //$fecha_generada=proxima_fecha($fecha_inicio_conteo->format('Y-m-d'), $contrato->DIA_CBR);
                $fecha_generada=$fecha_inicio_conteo->format('Y-m-d');
                $mes_generado=strtoupper($fecha_inicio_conteo->isoFormat('MMMM'));
                $año_generado=$fecha_inicio_conteo->format('Y'); 

                $deudas->push([ 'fecha'=>$fecha_generada, 'mes'=>$mes_generado, 'año'=>$año_generado ]);

                $fecha_inicio_conteo=$fecha_inicio_conteo->addMonth();
            }
        }
        return $deudas->sortByDesc('fecha');

    }
    //--------------------- FIN CALCULO DEUDAS -----------------
}
