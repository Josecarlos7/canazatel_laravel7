<?php 
namespace App\Traits;

use App\Contrato;
use App\Pago;
use App\PagoDetalle;
use App\Configuracion;
use App\DiasGratis;
use App\PagoOtro;
use Carbon\Carbon;
use Auth;
use Illuminate\Support\Collection;


trait PagoTrait{
    //--------------------- INICIO CALCULAR -----------------
    public function calculoPago( $nro_meses, $id_con, $fecha_solicitud ){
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
	//--------------------- FIN CALCULAR -----------------

	//--------------------- INICIO MENSUALIDAD -----------------
	public function pagoMensualidad($id_con, $numero_meses, $meses_tolerancia){
		$codigo=1;
    	$contrato=Contrato::where('ID_CON',$id_con)->join('plan','plan.ID_PLAN','=','contrato.ID_PLAN')->join('sucursal','sucursal.ID_SUC','=','contrato.ID_SUC')->first();
    	$existe=PagoDetalle::join('pago','pago.ID_PAG','=','pago_detalle.ID_PAG')
        ->join('contrato','contrato.ID_CON','=','pago.ID_CON')
        ->join('sucursal','sucursal.ID_SUC','=','contrato.ID_SUC')
        ->where('sucursal.ID_SUC',$contrato->ID_SUC)
        ->orderBy('pago_detalle.COD_PD','DESC')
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

        $dias_gratis=$this->calculaDiasgratis($numero_meses);

        if ($contrato->EST_CON == 'BAJA FORZOSA') {
            $numero_meses=$meses_tolerancia;
            $contrato->DEU_BF='NO';
            $contrato->save();
        }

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
            $detalle->PTS_XTR_PD=$contrato->PTS_XTR ;
    		$detalle->PRE_PTS_XTR_PD = $contrato->PRE_PTS_XTR;
            $detalle->PRE_MENS_PD=$contrato->PRE_MENS;
            //calculamos el descuento
            $descuento=$this->descuento($id_con, $contrato->PRE_MENS);
            //calculamos el monto por cada punto, se cobra a partir de DOS puntos

            

            $total_pagar=($contrato->PRE_MENS - $descuento) + ( $contrato->PTS_XTR * $contrato->PRE_PTS_XTR );

            //INICIO DESCUENTO DIAS
            $descuento_dias=\App\DescuentoDias::where('ID_CON',$contrato->ID_CON)->where('MES_DD',$detalle->MES_PD)->where('ANIO_DD',$detalle->ANIO_PD)->first();
            $descuento_dias_total=0;
            if ($descuento_dias) {
                $descuento_dias_total=$total_pagar-$descuento_dias->MONTO_DD;
            }
            //FIN DESCUENTO DIAS


            $detalle->MONTO_DESC=$descuento;
            $detalle->DIAS_DSC=$descuento_dias_total;
            $detalle->MONTO_PD=$total_pagar-$descuento_dias_total;
    		$detalle->FEC_PD=Carbon::now()->format('Y-m-d');
    		$detalle->HOR_PD=Carbon::now()->format('H:i:s');
            if ($i==0) {
                $pago->MES_INI=formato_fecha($fecha_inicio_conteo->format('Y-m-d'), $contrato->DIA_CBR);
                $pago->MES_FIN = Carbon::parse(formato_fecha($fecha_inicio_conteo->format('Y-m-d'), $contrato->DIA_CBR))->addMonth()->format('Y-m-d');
            }
            elseif ($i == $numero_meses-1) {
                $pago->MES_FIN = Carbon::parse(formato_fecha($fecha_inicio_conteo->format('Y-m-d'), $contrato->DIA_CBR))->addMonth()->format('Y-m-d');
            }
            $inicio_fecha = Carbon::parse(formato_fecha($fecha_inicio_conteo->format('Y-m-d'), $contrato->DIA_CBR))->format('Y-m-d');
            $proxima_fecha = Carbon::parse(formato_fecha($fecha_inicio_conteo->format('Y-m-d'), $contrato->DIA_CBR))->addMonth()->format('Y-m-d');
            $detalle->FEC_INI_PD=$inicio_fecha;//DESDE
            $detalle->FEC_FIN_PD=Carbon::parse($proxima_fecha)->addDays($dias_gratis)->format('Y-m-d'); //HASTA
            $detalle->save();
        }
        //Registramos proxima fecha de pago en Pago
        $pago->FEC_PROX=Carbon::parse($proxima_fecha)->addDays($dias_gratis)->format('Y-m-d');
        $pago->save();
        //Cambiamos la fecha de cobro a una nueva
        $contrato->DIA_CBR=Carbon::parse($proxima_fecha)->addDays($dias_gratis)->isoFormat('D');
        $contrato->save();
    	return $pago;
	}
    //--------------------- FIN MENSUALIDAD -----------------

    public function descuento($id_con, $mensualidad){
        $descuento=0;
        $contrato=Contrato::where('ID_CON',$id_con)->with('convenio')->first();
        if (count($contrato->convenio)!=0) {
            $tipo_convenio=$contrato->convenio[0]->TIPO_CVN;
            $descuento_convenio=$contrato->convenio[0]->DESC_CVN;
            if ($tipo_convenio == 'DESCUENTO') {
                $descuento = $mensualidad*($descuento_convenio/100);
            }else{
                $descuento = $mensualidad;
            }
        }
        return $descuento;
    }

    //--------------------- INICIO CALCULO DIAS GRATIS -----------------
    public function calculaDiasgratis($nro_mes){
        $rangos=DiasGratis::orderBy('NRO_MESES','asc')->get();
        $dias_gratis=0;
        foreach ($rangos as $rango) {
            if ($nro_mes>=$rango->NRO_MESES) {
                $dias_gratis=$rango->NRO_DIAS;        
            }
        }
        return $dias_gratis;
    }
    //--------------------- FIN CALCULO DIAS GRATIS -----------------


    //--------------------- INICIO PAGO OTROS -----------------
    public function pagoOtros($id_con, $otros, $monto){
        $codigo=1;
        $pago=new Pago;
        $pago->ID_CON=$id_con;
        $pago->ID_USU=Auth::user()->ID_USU;
        $pago->MOT_PAG=$otros;
        $pago->FEC_PAG=Carbon::now()->format('Y-m-d');
        $pago->HOR_PAG=Carbon::now()->format('H:i:s');
        $pago->save();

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

        $detalle=new PagoDetalle;
        $detalle->ID_PAG=$pago->ID_PAG;
        $detalle->COD_PD=$codigo;
        $detalle->MONTO_PD=$monto;
        $detalle->FEC_PD=Carbon::now()->format('Y-m-d');
        $detalle->HOR_PD=Carbon::now()->format('H:i:s');
        $detalle->save();
        return $pago;
    }

    public function pagoCompraMateriales($request){
        $pago=new Pago;
        $pago->ID_CON=$request->id_con;
        $pago->ID_USU=Auth::user()->ID_USU;
        $pago->MOT_PAG='VENTA MATERIALES';
        $pago->FEC_PAG=Carbon::now()->format('Y-m-d');
        $pago->HOR_PAG=Carbon::now()->format('H:i:s');
        $pago->save();

        for ($i = 0; $i < count($request->input('monto_po')) ; $i++) { 
            $otro=new PagoOtro;
            $otro->ID_PAG=$pago->ID_PAG;
            $otro->DET_PO=$request->input('det_po.'.$i);
            $otro->CANT_PO=$request->input('cant_po.'.$i);
            $otro->MONTO_PO=$request->input('monto_po.'.$i);
            $otro->save();
        }
        return $pago;
    }
    //--------------------- FIN PAGO OTROS -----------------

	
}