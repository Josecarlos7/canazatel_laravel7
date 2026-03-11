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


trait DeudaTrait{
	//--------------------- INICIO CALCULO DEUDAS -----------------
    /*public function calculaPostDeudas($id_con){
        $contrato=Contrato::find($id_con);
        $fecha_solicitud=$contrato->FEC_SOL;

        $ultimo=PagoDetalle::join('pago','pago.ID_PAG','=','pago_detalle.ID_PAG')->where('ID_CON',$id_con)->where('MOT_PAG','MENSUALIDAD')->orderBy('pago_detalle.ID_PD','DESC')->first();
        if ($ultimo) {
            //usando helper para calcular la nueva fecha
            $nueva_fecha=fecha_primero_mes($ultimo->ANIO_PD.'-'.$ultimo->NRO_MES.'-01');//armamos la fecha 
            $fecha_inicio_conteo=Carbon::parse($nueva_fecha);
            
        }else{
            //usando helper para calcular nueva fecha
            $nueva_fecha=fecha_primero_mes($fecha_solicitud);
            $fecha_inicio_conteo=Carbon::parse($nueva_fecha);
        }
        $actual=Carbon::now()->format('Y-m-d');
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

    }*/
    //--------------------- FIN CALCULO DEUDAS -----------------

    //--------------------- INICIO CALCULO DEUDAS -----------------
    public function calculaDeudas($id_con){
        $contrato=Contrato::where('ID_CON',$id_con)->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')->first();
        $fecha_solicitud=$contrato->FEC_SOL;
        $ultimo=PagoDetalle::join('pago','pago.ID_PAG','=','pago_detalle.ID_PAG')->where('ID_CON',$id_con)->where('MOT_PAG','MENSUALIDAD')->orderBy('pago_detalle.ID_PD','DESC')->first();
        if ($ultimo) {
            //usando helper para calcular la nueva fecha
            $nueva_fecha=formato_fecha($ultimo->ANIO_PD.'-'.$ultimo->NRO_MES.'-01', $contrato->DIA_CBR);//armamos la fecha 
            $fecha_inicio_conteo=Carbon::parse($nueva_fecha)->addMonth();//SE LE AUMENTA UN MES
            
        }else{
            //usando helper para calcular nueva fecha
            $nueva_fecha=formato_fecha($fecha_solicitud, $contrato->DIA_CBR);
            $fecha_inicio_conteo=Carbon::parse($nueva_fecha);//NO SE LE AUMENTA UN MES
        }
        if ($contrato->EST_CON == 'BAJA FORZOSA' AND $contrato->FEC_BF != null) {
            $fec_bf=Carbon::parse($contrato->FEC_BF);
            $actual=$fec_bf->addMonth()->format('Y-m-d');//LE AUMENTAMOS UN MES PORQUE SI NO NO CONTRARA AL MES ACTUAL, SINO HASTA EL PROXIMO PRIMERO DEL MES
        }else{
            $actual=Carbon::now()->addMonth()->format('Y-m-d');//LE AUMENTAMOS UN MES PORQUE SI NO NO CONTRARA AL MES ACTUAL, SINO HASTA EL PROXIMO PRIMERO DEL MES
        }
        $diferencia=$fecha_inicio_conteo->diffInMonths($actual);
        $meses_tolerancia=$this->meses_tolerancia($contrato->TIPO_PAGO);
        if ($diferencia>$meses_tolerancia) {
            $diferencia=$meses_tolerancia;
        }
        //calculo cuando ya no hay deudas, buscanos con este comentario
        if ($contrato->EST_CON=='BAJA FORZOSA' AND $contrato->DEU_BF=='NO') {
            $diferencia=0;
        }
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
        if (count($deudas)==0) {
            return collect([]);//retornamos vacio si no hay nada 
        }
        return $deudas->sortByDesc('fecha');

    }
    //--------------------- FIN CALCULO DEUDAS -----------------


    //--------------------- INICIO LISTADO DE DEUDORES -----------------
    /*           Por si acaso estas dos funciones son gemelas, si hay algun cambio debera hacerse a las dos           */
    public function deudoresTrait($clientes){
        $deudores=collect([]);
        foreach ($clientes as $cliente) {
            $fecha_generada=$this->calculaDeudas($cliente->ID_CON);
            if ($cliente->EST_CON == 'BAJA FORZOSA' AND $cliente->FEC_BF != null) {
                $actual=$cliente->FEC_BF;
            }
            else{
                $actual=Carbon::now()->format('Y-m-d');
            }
            //$primera_fecha_generada=Carbon::parse($fecha_generada->firstWhere('fecha')['fecha']);
            $primera_fecha_generada=Carbon::parse($fecha_generada->last()['fecha']);
            $dias_deuda=$primera_fecha_generada->diffInDays($actual);
            $tipo_alerta=$this->tipo_alerta($dias_deuda, $cliente->TIPO_PAGO);
            $mensaje=$this->mensaje($dias_deuda, $cliente->TIPO_PAGO);
            if ($fecha_generada->last()['fecha']!=NULL) {
                $deudores->push([
                    'id_cli'=>$cliente->ID_CLI,
                    'id_con'=>$cliente->ID_CON,
                    'ultima_fecha'=>$fecha_generada->firstWhere('fecha'),//obtiene el primer mes de deuda; ej: meses[enero, febrero, marzo]= obtendra 'enero'
                    'dias_deuda'=>$dias_deuda,
                    'nom_cli'=>$cliente->NOM_CLI,
                    'ape_cli'=>$cliente->APE_CLI,
                    'ci_cli'=>$cliente->CI_CLI,
                    'dir_cli'=>$cliente->DIR_CLI,
                    'cod_cli'=>$cliente->COD_CLI,
                    'tipo_pago'=>$cliente->TIPO_PAGO,
                    'alerta'=>$tipo_alerta,
                    'mensaje'=>$mensaje,
                    ]);
            }
        }   
        return $deudores;
    }

    public function deudorTrait($cliente){
        $deudor=collect([]);
        $fecha_generada=$this->calculaDeudas($cliente->ID_CON);
        if ($cliente->EST_CON == 'BAJA FORZOSA' AND $cliente->FEC_BF != null) {
            $actual=$cliente->FEC_BF;
        }    
        else{
            $actual=Carbon::now()->format('Y-m-d');

        }
        //$primera_fecha_generada=Carbon::parse($fecha_generada->firstWhere('fecha')['fecha']);
        $primera_fecha_generada=Carbon::parse($fecha_generada->last()['fecha']);
        $dias_deuda=$primera_fecha_generada->diffInDays($actual);
        $tipo_alerta=$this->tipo_alerta($dias_deuda, $cliente->TIPO_PAGO);
        $mensaje=$this->mensaje($dias_deuda, $cliente->TIPO_PAGO);
        if ($fecha_generada->last()['fecha']!=NULL) {
            $deudor->push([
                'id_cli'=>$cliente->ID_CLI,
                'id_con'=>$cliente->ID_CON,
                'ultima_fecha'=>$fecha_generada->firstWhere('fecha'),//obtiene el primer mes de deuda; ej: meses[enero, febrero, marzo]= obtendra 'enero'
                'dias_deuda'=>$dias_deuda,
                'nom_cli'=>$cliente->NOM_CLI,
                'ape_cli'=>$cliente->APE_CLI,
                'ci_cli'=>$cliente->CI_CLI,
                'dir_cli'=>$cliente->DIR_CLI,
                'cod_cli'=>$cliente->COD_CLI,
                'tipo_pago'=>$cliente->TIPO_PAGO,
                'alerta'=>$tipo_alerta,
                'mensaje'=>$mensaje,
                ]);
        }
        return $deudor;
    }


    public function puntualesTrait($clientes){
        $deudores=collect([]);
        foreach ($clientes as $cliente) {
            $fecha_generada=$this->calculaDeudas($cliente->ID_CON);
            if ($cliente->EST_CON == 'BAJA FORZOSA' AND $cliente->FEC_BF != null) {
                $actual=$cliente->FEC_BF;
            }
            else{
                $actual=Carbon::now()->format('Y-m-d');
            }
            //$primera_fecha_generada=Carbon::parse($fecha_generada->firstWhere('fecha')['fecha']);
            $primera_fecha_generada=Carbon::parse($fecha_generada->last()['fecha']);
            $dias_deuda=$primera_fecha_generada->diffInDays($actual);
            $tipo_alerta=$this->tipo_alerta($dias_deuda, $cliente->TIPO_PAGO);
            $mensaje=$this->mensaje($dias_deuda, $cliente->TIPO_PAGO);
            if ($fecha_generada->last()['fecha']==NULL) {
                $deudores->push([
                    'id_cli'=>$cliente->ID_CLI,
                    'id_con'=>$cliente->ID_CON,
                    'ultima_fecha'=>$fecha_generada->firstWhere('fecha'),//obtiene el primer mes de deuda; ej: meses[enero, febrero, marzo]= obtendra 'enero'
                    'dias_deuda'=>$dias_deuda,
                    'nom_cli'=>$cliente->NOM_CLI,
                    'ape_cli'=>$cliente->APE_CLI,
                    'ci_cli'=>$cliente->CI_CLI,
                    'dir_cli'=>$cliente->DIR_CLI,
                    'cod_cli'=>$cliente->COD_CLI,
                    'tipo_pago'=>$cliente->TIPO_PAGO,
                    'alerta'=>$tipo_alerta,
                    'mensaje'=>$mensaje,
                    ]);
            }
        }   
        return $deudores;
    }

    public function tipo_alerta($dias_deuda, $tipo_pago){
        $tipo_alerta='';
            //PRE PAGO 1 mes de tolerancia
        if ($tipo_pago == 'PRE-PAGO') {

            if ($dias_deuda <= 15) {
                $tipo_alerta='';
            }elseif ($dias_deuda <= 30) {
                $tipo_alerta='warning';
            }else{
                $tipo_alerta='danger';
            }

        }
            //POST PAGO 2 meses de tolerancia
        if ($tipo_pago == 'POST-PAGO') {
            if ($dias_deuda <= 30) {
                $tipo_alerta='';
            }elseif ($dias_deuda <= 60) {
                $tipo_alerta='warning';
            }else{
                $tipo_alerta='danger';
            }

        }
        return $tipo_alerta;
    }

    public function mensaje($dias_deuda, $tipo_pago){
        $mensaje='';
            //PRE PAGO 1 mes de tolerancia
        if ($tipo_pago == 'PRE-PAGO') {

            if ($dias_deuda <= 15) {
                $mensaje='';
            }elseif ($dias_deuda <= 30) {
                $mensaje='';
            }else{
                $mensaje='EN CORTE';
            }

        }
            //POST PAGO 2 meses de tolerancia
        if ($tipo_pago == 'POST-PAGO') {
            if ($dias_deuda <= 30) {
                $mensaje='';
            }elseif ($dias_deuda <= 60) {
                $mensaje='';
            }else{
                $mensaje='EN CORTE';
            }

        }
        return $mensaje;
    }

    public function meses_tolerancia($tipo_pago){
        $meses=0;
            //PRE PAGO 1 mes de tolerancia
        if ($tipo_pago == 'PRE-PAGO') {
            $meses=1;
        }
            //POST PAGO 2 meses de tolerancia
        if ($tipo_pago == 'POST-PAGO') {
            $meses=2;
        }
        return $meses;
    }
    //--------------------- FIN LISTADO DE DEUDORES -----------------
}