<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Pago;
use App\PagoDetalle;
use App\Plan;
use App\Contrato;
use App\Configuracion;
use App\DescuentoDias;
use App\Cliente;
use Carbon\Carbon;
use Session;
use Auth;
use PDF;
use App\Traits\PagoTrait;
use App\Traits\DeudaTrait;

class PagoController extends Controller
{

    use PagoTrait;
    use DeudaTrait;

    public function calcular($nro_meses, $id_con){
        $contrato=Contrato::where('ID_CON',$id_con)
        ->join('plan','plan.ID_PLAN','=','contrato.ID_PLAN')
        ->with('convenio')
        ->first();
        $fecha_inicio_conteo=$this->calculoPago( $nro_meses, $id_con, $contrato->FEC_SOL );
        $dias_gratis=$this->calculaDiasgratis($nro_meses);
        $meses_tolerancia=$this->meses_tolerancia($contrato->TIPO_PAGO);
    	echo view('cliente.parcial.calcular',compact('nro_meses','contrato','fecha_inicio_conteo','id_con','dias_gratis','meses_tolerancia'))->render();
    }

    public function calcula_dias_cancela($id_con){
        $cliente=Contrato::where('ID_CON',$id_con)
        ->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
        ->join('plan','plan.ID_PLAN','=','contrato.ID_PLAN')
        ->first();
        $alerta=$this->deudorTrait($cliente);
        return view('cliente.parcial.calcular_dias_cancela', compact('cliente','alerta'))->render();
    }

    public function calcula_dias_descuenta($id_con){
        $cliente=Contrato::where('ID_CON',$id_con)
        ->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
        ->join('plan','plan.ID_PLAN','=','contrato.ID_PLAN')
        ->first();
        return view('cliente.parcial.calcular_dias_descuenta', compact('cliente'))->render();
    }

    public function calcula_puntos_extra($id_con){
        $cliente=Contrato::where('ID_CON',$id_con)
        ->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
        ->join('plan','plan.ID_PLAN','=','contrato.ID_PLAN')
        ->first();
        return view('cliente.parcial.calcular_puntos_extra', compact('cliente'))->render();
    }

    public function store(Request $request){
        $contrato=Contrato::find($request->id_con);
        if ($contrato->EST_CON == 'BAJA FORZOSA') {
            return response()->json('El cliente esta en baja FORZOSA, no puede pagar ninguna mensualidad',500);
        }
        $meses_tolerancia=$this->meses_tolerancia($contrato->TIPO_PAGO);
        
        $pago = $this->pagoMensualidad($request->id_con, $request->nro_mes, $meses_tolerancia);  
        mi_log('REGISTRO','Registro pago del contrato: '.$contrato->COD_CON);
    	
        return response()->json($pago->ID_PAG);
    }

    

    public function otros(Request $request){
        if (!$request->otros) {
            return response()->json('Debe seleccionar un pago',500);
        }
        $cnf=Configuracion::first();
        $monto=0;
        switch ($request->otros) {
            case 'RECONEXION':
                $monto=$cnf->PRE_RECONEXION;
                $pago = $this->pagoOtros($request->id_con, $request->otros, $monto);
                Contrato::where('ID_CON',$request->id_con)->update(['EST_CON' => 'PENDIENTE', 'TXT_CON' => $request->otros]);
                break;
            case 'REPARACION':
                $monto=$cnf->PRE_REPARACION;
                $pago = $this->pagoOtros($request->id_con, $request->otros, $monto);
                Contrato::where('ID_CON',$request->id_con)->update(['EST_CON' => 'PENDIENTE', 'TXT_CON' => $request->otros]);
                break; 
            case 'TRASLADO INTERNO':
                $monto=$cnf->PRE_TRASLADO_I;
                $pago = $this->pagoOtros($request->id_con, $request->otros, $monto);
                Contrato::where('ID_CON',$request->id_con)->update(['EST_CON' => 'PENDIENTE', 'TXT_CON' => $request->otros]);
                break; 
            case 'TRASLADO EXTERNO':
                $monto=$cnf->PRE_TRASLADO_E;
                $pago = $this->pagoOtros($request->id_con, $request->otros, $monto);
                Contrato::where('ID_CON',$request->id_con)->update(['EST_CON' => 'PENDIENTE', 'TXT_CON' => $request->otros]);
                break; 
            case 'CAMBIO ONT':
                $monto=$cnf->PRE_CAMBIO_ONT;
                $pago = $this->pagoOtros($request->id_con, $request->otros, $monto);
                Contrato::where('ID_CON',$request->id_con)->update(['EST_CON' => 'PENDIENTE', 'TXT_CON' => $request->otros]);
                break;                
            case 'REPOSICION DE CABLE':
                $monto=$cnf->PRE_REPO_CABLE;
                $pago = $this->pagoOtros($request->id_con, $request->otros, $monto);
                Contrato::where('ID_CON',$request->id_con)->update(['EST_CON' => 'PENDIENTE', 'TXT_CON' => $request->otros]);
                break;
            case 'TRASLADO INTERNO DE SERVICIO':
                $monto=$cnf->PRE_TRAS_INT_SERV;
                $pago = $this->pagoOtros($request->id_con, $request->otros, $monto);
                Contrato::where('ID_CON',$request->id_con)->update(['EST_CON' => 'PENDIENTE', 'TXT_CON' => $request->otros]);
                break;    
            case 'TRASLADO EXTERNO DE SERVICIO':
                $monto=$cnf->PRE_TRAS_EXT_SERV;
                $pago = $this->pagoOtros($request->id_con, $request->otros, $monto);
                Contrato::where('ID_CON',$request->id_con)->update(['EST_CON' => 'PENDIENTE', 'TXT_CON' => $request->otros]);
                break; 
            case 'REPARACION GRATIS':
                $monto=$cnf->PRE_REP_GRTS;
                $pago = $this->pagoOtros($request->id_con, $request->otros, $monto);
                Contrato::where('ID_CON',$request->id_con)->update(['EST_CON' => 'PENDIENTE', 'TXT_CON' => $request->otros]);
                break;  
            case 'RECONEXION GRATIS':
                $monto=$cnf->PRE_REC_GRTS;
                $pago = $this->pagoOtros($request->id_con, $request->otros, $monto);
                Contrato::where('ID_CON',$request->id_con)->update(['EST_CON' => 'PENDIENTE', 'TXT_CON' => $request->otros]);
                break;      
            case 'DIAS CANCELA':
                $otros='PAGO POR: '.$request->dias.' DIAS DE USO DEL SERVICIO';
                $monto=$request->monto;
                $pago = $this->pagoOtros($request->id_con, $otros, $monto);
                $contrato = Contrato::where('ID_CON',$request->id_con)->first();
                $contrato->FEC_FIN=Carbon::now()->format('Y-m-d');
                $contrato->HOR_FIN=Carbon::now()->format('H:i:s');
                $contrato->EST_CON='CANCELADO';
                $contrato->save();
                break;     
            case 'DESCUENTO DIAS':
                if ($request->dias < 1) {
                    return response()->json('Los dias no pueden ser menor a 1',500);
                }

                $contrato=Contrato::find($request->id_con);
                $deudas=$this->calculaDeudas($request->id_con);
                if (count($deudas)==0) {
                    return response()->json('El cliente no tiene meses con deuda',500);
                }
                $descuento_existe=DescuentoDias::where('ID_CON',$request->id_con)->where('MES_DD',$deudas[0]['mes'])->where('ANIO_DD',$deudas[0]['año'])->first();
                if ($descuento_existe) {
                    return response()->json('Ya existe un registro de "Descuento por Dias", debe pagar al menos una mensualidad para poder registrar otro "Descuento por Dias"',500);
                }
                
                $otros='DESCUENTO POR '.$request->dias.' DIAS SIN SERVICIO';
                $monto=$request->monto;
                $pago = $this->pagoOtros($request->id_con, $otros, $monto);

                // $ultimo_mes = $this->deudorTrait($contrato);
                // dd($ultimo_mes[0]['ultima_fecha']['fecha']);
                //Registro de pago por dias
                $descuento= new DescuentoDias;
                $descuento->ID_CLI= $contrato->ID_CLI;
                $descuento->ID_CON=$request->id_con;
                $descuento->MES_DD=$deudas[0]['mes'];
                $descuento->ANIO_DD=$deudas[0]['año'];
                $descuento->MONTO_DD=$monto;
                $descuento->DIAS_DD=$request->dias;
                $descuento->FEC_DD=$deudas[0]['fecha'];
                $descuento->save();


                break;   
            case 'PUNTOS EXTRA':
                if ($request->puntos==0 OR $request->puntos=='') {
                    return response()->json('Ingrese datos validos',500);
                }
                $otros='INSTALACION DE '.$request->puntos.' PUNTO(S) EXTRA';
                $monto=$request->monto;
                $pago = $this->pagoOtros($request->id_con, $otros, $monto);

                $contrato=Contrato::find($request->id_con);
                $contrato->EST_CON='PENDIENTE';
                $contrato->TXT_CON=$otros;
                $contrato->PTS_XTR=$contrato->PTS_XTR+$request->puntos;
                $contrato->save();
                //Contrato::where('ID_CON',$request->id_con)->update(['EST_CON' => 'PENDIENTE', 'TXT_CON' => $otros]);//con puntos extra
                break;                      
            case 'VENTA MATERIALES':
                if ($request->input('monto_po')==null) {
                    return response()->json('No ingreso ninguna fila con monto',500);
                }
                $pago = $this->pagoCompraMateriales($request);
                break;        
            default:
                break;
        }
        $contrato=Contrato::find($request->id_con);
        mi_log('REGISTRO','Registro otros pagos del contrato: '.$contrato->COD_CON);
        return response()->json($pago->ID_PAG);
    }

    public function elimina(Request $request){
        PagoDetalle::where('ID_PD',$request->id_pd)->delete();
        return response()->json('Pago eliminado exitosamente');
    }

    public function pdfPago($id_pag){
        $pago=Pago::find($id_pag);
        $contrato=Contrato::join('pago','pago.ID_CON','=','contrato.ID_CON')
        ->join('sucursal','sucursal.ID_SUC','=','contrato.ID_SUC')
        ->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
        ->where('ID_PAG',$id_pag)
        ->first();
        if ($pago->MOT_PAG=='VENTA MATERIALES' OR $pago->MOT_PAG=='COMPRA MATERIALES') {
            $pago=Pago::join('contrato','contrato.ID_CON','=','pago.ID_CON')
            ->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
            ->join('users','users.ID_USU','=','pago.ID_USU')
            ->where('pago.ID_PAG',$id_pag)
            ->with('otros')
            ->first();
            $pdf = PDF::setPaper('LETTER','portrait')->loadView('pdf.pdfReciboCompraMateriales', compact('pago','contrato'));
        }
        else{
            $pagos=PagoDetalle::join('pago','pago.ID_PAG','=','pago_detalle.ID_PAG')
            ->join('contrato','contrato.ID_CON','=','pago.ID_CON')
            ->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
            ->join('users','users.ID_USU','=','pago.ID_USU')
            ->where('pago.ID_PAG',$id_pag)
            ->get();
            $pdf = PDF::setPaper('LETTER','portrait')->loadView('pdf.pdfLote', compact('pagos','contrato'));
        }
        //612pt x 792pt = hoja tamaño carta
        //$pdf = PDF::setPaper(array(0,0,612,396))->loadView('pdf.pdfLote', compact('pagos','contrato'));
        return $pdf->stream('PAGOS REALIZADOS.pdf');
    }

    public function pdfRecibo($id_pag){
        $pago=Pago::find($id_pag);
        $contrato=Contrato::join('pago','pago.ID_CON','=','contrato.ID_CON')
        ->join('sucursal','sucursal.ID_SUC','=','contrato.ID_SUC')
        ->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
        ->join('plan','plan.ID_PLAN','=','contrato.ID_PLAN')
        ->where('contrato.ID_CON',$pago->ID_CON)
        ->first();
        if ($pago->MOT_PAG=='VENTA MATERIALES' OR $pago->MOT_PAG=='COMPRA MATERIALES') {
            $pago=Pago::join('contrato','contrato.ID_CON','=','pago.ID_CON')
            ->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
            ->join('users','users.ID_USU','=','pago.ID_USU')
            ->where('pago.ID_PAG',$id_pag)
            ->with('otros')
            ->first();
            $pdf = PDF::setPaper('LETTER','portrait')->loadView('pdf.pdfReciboCompraMateriales', compact('pago','contrato'));
        }else{
            $pago=PagoDetalle::join('pago','pago.ID_PAG','=','pago_detalle.ID_PAG')
            ->join('contrato','contrato.ID_CON','=','pago.ID_CON')
            ->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
            ->join('users','users.ID_USU','=','pago.ID_USU')
            ->where('pago.ID_PAG',$id_pag)
            ->first();
            //612pt x 792pt = hoja tamaño carta
            $pdf = PDF::setPaper('LETTER','portrait')->loadView('pdf.pdfRecibo', compact('pago','contrato'));
        }
		return $pdf->stream('RECIBO.pdf');
    }

    public function pdfMensualidad($id_pd){
        $contrato=Contrato::join('pago','pago.ID_CON','=','contrato.ID_CON')
        ->join('pago_detalle','pago_detalle.ID_PAG','=','pago.ID_PAG')
        ->join('sucursal','sucursal.ID_SUC','=','contrato.ID_SUC')
        ->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
        ->join('plan','plan.ID_PLAN','=','contrato.ID_PLAN')
        ->where('pago_detalle.ID_PD',$id_pd)
        ->first();
        
        $pago=PagoDetalle::join('pago','pago.ID_PAG','=','pago_detalle.ID_PAG')
        ->join('contrato','contrato.ID_CON','=','pago.ID_CON')
        ->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
        ->join('users','users.ID_USU','=','pago.ID_USU')
        ->where('pago_detalle.ID_PD',$id_pd)
        ->first();
        //612pt x 792pt = hoja tamaño carta
        $pdf = PDF::setPaper('LETTER','portrait')->loadView('pdf.pdfRecibo', compact('pago','contrato'));
        
        return $pdf->stream('RECIBO MES.pdf');
    }

    public function pdfReciboInstalacion($id_pag){
        $pago=Pago::join('contrato','contrato.ID_CON','=','pago.ID_CON')
        ->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
        ->join('users','users.ID_USU','=','pago.ID_USU')
        ->where('pago.ID_PAG',$id_pag)
        ->with('detalles')
        ->with('otros')
        ->first();

        $contrato=Contrato::join('pago','pago.ID_CON','=','contrato.ID_CON')
        ->join('sucursal','sucursal.ID_SUC','=','contrato.ID_SUC')
        ->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
        ->join('plan','plan.ID_PLAN','=','contrato.ID_PLAN')
        ->where('contrato.ID_CON',$pago->ID_CON)
        ->first();

        $pdf = PDF::setPaper('LETTER','portrait')->loadView('pdf.pdfReciboInstalacion', compact('pago','contrato'));
        return $pdf->stream('RECIBO INSTALACION.pdf');
    }


}
