<?php 
namespace App\Traits;

use App\Contrato;
use App\Pago;
use App\PagoDetalle;
use App\Plan;
use App\DiasGratis;
use App\PagoOtro;
use Carbon\Carbon;
use Auth;

trait PagoInstalacionTrait{
	//--------------------- INICIO INSTALACION -----------------
	public function pagoInstalacion($id_con, $request){
        $codigo=1;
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
        $contrato=Contrato::where('ID_CON',$id_con)->join('plan','plan.ID_PLAN','=','contrato.ID_PLAN')->first();

        //POST PAGO paga instalacion
        if ($contrato->TIPO_PAGO=='POST-PAGO') {
            $pago=new Pago;
            $pago->ID_CON=$id_con;
            $pago->ID_USU=Auth::user()->ID_USU;
            $pago->MOT_PAG='INSTALACION';
            $pago->FEC_PAG=Carbon::now()->format('Y-m-d');
            $pago->HOR_PAG=Carbon::now()->format('H:i:s');
            $pago->save();

            $detalle=new PagoDetalle;
            $detalle->ID_PAG=$pago->ID_PAG;
            $detalle->COD_PD=$codigo;
            $detalle->MONTO_PD=$contrato->PRE_INST;
            $detalle->FEC_PD=Carbon::now()->format('Y-m-d');
            $detalle->HOR_PD=Carbon::now()->format('H:i:s');
            $detalle->save();

            if ($request->pts_xtr>0) {
                $otro=new PagoOtro;
                $otro->ID_PAG=$pago->ID_PAG;
                $otro->DET_PO='PAGO '.$request->pts_xtr.' PUNTOS EXTRA EN INSTALACION';
                $otro->MONTO_PO=$request->pts_xtr * $contrato->PRE_PTS_INST_XTR;;
                $otro->save();
            }
        }

        //PRE-PAGO no paga instalacion pero si paga por puntos extras si es que los tubiera
        if ($contrato->TIPO_PAGO=='PRE-PAGO') {
            if ($request->pts_xtr>0) {
                $pago=new Pago;
                $pago->ID_CON=$id_con;
                $pago->ID_USU=Auth::user()->ID_USU;
                $pago->MOT_PAG='INSTALACION';
                $pago->FEC_PAG=Carbon::now()->format('Y-m-d');
                $pago->HOR_PAG=Carbon::now()->format('H:i:s');
                $pago->save();

                $detalle=new PagoDetalle;
                $detalle->ID_PAG=$pago->ID_PAG;
                $detalle->COD_PD=$codigo;
                $detalle->MONTO_PD=0; //PREPAGO NO PAGA
                $detalle->FEC_PD=Carbon::now()->format('Y-m-d');
                $detalle->HOR_PD=Carbon::now()->format('H:i:s');
                $detalle->save();

                $otro=new PagoOtro;
                $otro->ID_PAG=$pago->ID_PAG;
                $otro->DET_PO='PAGO '.$request->pts_xtr.' PUNTOS EXTRA EN INSTALACION';
                $otro->MONTO_PO=$request->pts_xtr * $contrato->PRE_PTS_INST_XTR;;
                $otro->save();
            }
        }
        
        
    }
	//--------------------- FIN INSTALACION -----------------
}