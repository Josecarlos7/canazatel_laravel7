<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Contrato;
use App\Cliente;
use App\Convenio;
use App\Plan;
use Auth;
use Carbon\Carbon;
use PDF;

use App\Traits\PagoInstalacionTrait;
use App\Traits\DeudaTrait;

class ContratoController extends Controller
{
	use PagoInstalacionTrait;
    use DeudaTrait;


    public function store(Request $request){
        if ($request->fec_sol < '2008-06-15') {
            return response()->json('La fecha no puede ser menor a: 2008-06-15',500);
        }
        if ($request->pts_xtr<0) {
            return response()->json('La cantidad de puntos extra no puede ser menor a cero',500);
        }
        if ($request->fec_sol > Carbon::now()->format('Y-m-d')) {
            return response()->json('La fecha de solicitud no puede ser mayor a la fecha actual',500);
        }
        $existe=Contrato::where('ID_CLI',$request->id_cli)->where('EST_CON','<>','CANCELADO')->first();
        if ($existe) {
            return view('cliente.parcial.respuesta_nuevo',compact('existe'))->render();
        }
        $numero=1;
        $cliente=Cliente::find($request->id_cli);
        $ultimo=Contrato::orderBy('ID_CON','DESC')->where('ID_SUC',$cliente->ID_SUC)->first();
        if ($ultimo) {
            $numero=$ultimo->COD_CON+1;
        }
        $cliente->EST_CLI='ACTIVO';//Activamos al cliente por si estaba inactivo
        $cliente->save();

        $contrato=new Contrato;
        $contrato->ID_CLI=$request->id_cli;
        $contrato->ID_SUC=$cliente->ID_SUC;
        $contrato->ID_PLAN=$request->id_plan;
        $contrato->ID_USU_ACT=Auth::user()->ID_USU;
        $contrato->COD_CON=$numero;
        $contrato->TIPO_PAGO=$request->tipo_pago;
        $contrato->FEC_SOL=$request->fec_sol;
        $contrato->HOR_SOL=Carbon::now()->format('H:i:s');
        $contrato->DIA_CBR=Carbon::parse($request->fec_sol)->isoFormat('D');
        $contrato->PTS_XTR=$request->pts_xtr;
        $contrato->save();
        mi_log('REGISTRO','Registro contrato de  cliente'.$cliente->NOM_CLI.' '.$cliente->APE_CLI);

        if ($request->convenio == 'SI') {
            $convenio= new Convenio;
            $convenio->ID_CON=$contrato->ID_CON;
            $convenio->TIPO_CVN=$request->tipo_cvn;
            if ($request->desc_cvn=='' OR $request->desc_cvn==0) {
                $convenio->DESC_CVN=0;
            }else{   
                $convenio->DESC_CVN=$request->desc_cvn;
            }
            $convenio->save();
        }

        //Solo se paga la instalacion si es la primera vez que solicita contrato
        if (Contrato::where('ID_CLI',$request->id_cli)->where('ID_CON','<>',$contrato->ID_CON)->count() == 0 ) {
            $this->pagoInstalacion($contrato->ID_CON, $request);
        }

        //SI ES PREPAGO SIEMPRE EMPEZARA EL PRIMERO DE CADA MES
        // if ($request->tipo_pago == 'PRE-PAGO') {
        //     $contrato->DIA_CBR=1;
        //     $contrato->save();
        // }

        
        //sumamos +1 porque contamos el punto del contrato q se sobreentiende
        Contrato::where('ID_CON',$contrato->ID_CON)->update(['EST_CON' => 'PENDIENTE', 'TXT_CON' => 'INSTALACION NUEVA PARA '.($contrato->PTS_XTR+1).' PUNTO(S)']);

        return view('cliente.parcial.respuesta_nuevo',compact('existe'))->render();
    }

    public function actualiza(Request $request){
        $contrato=Contrato::find($request->id_con);
        if ($request->fec_sol > Carbon::now()->format('Y-m-d')) {
                return response()->json('La fecha de solicitud no puede ser mayor que la fecha actual',500);
        }
        if ($contrato->EST_CON=='ACTIVO') {
            if ($request->fec_ini > Carbon::now()->format('Y-m-d')) {
                return response()->json('La fecha de activacion no puede ser mayor que la fecha actual',500);
            }
            if ($request->fec_ini < $request->fec_sol) {
                return response()->json('La fecha de activacion no puede ser menor a la fecha de la solicitud',500);
            }
            $contrato->FEC_INI=$request->fec_ini;
        }
        $contrato->ID_PLAN=$request->id_plan;
        $contrato->TIPO_PAGO=$request->tipo_pago;
        $contrato->FEC_SOL=$request->fec_sol;
        $contrato->DIA_CBR=Carbon::parse($request->fec_sol)->isoFormat('D');
        $contrato->PTS_XTR=$request->pts_xtr;
        //$contrato->EST_CON='PENDIENTE'; //esta por verse
        $contrato->save();
        $cliente=Cliente::find($contrato->ID_CLI);

        if ($request->convenio == 'SI') {
            $convenio= new Convenio;
            if ($request->id_cvn!=0) {
                $convenio=Convenio::find($request->id_cvn);
            }
            $convenio->ID_CON=$contrato->ID_CON;
            $convenio->TIPO_CVN=$request->tipo_cvn;
            if ($request->desc_cvn=='' OR $request->desc_cvn==0) {
                $convenio->DESC_CVN=0;
            }else{   
                $convenio->DESC_CVN=$request->desc_cvn;
            }
            $convenio->save();
        }


        mi_log('MODIFICO','Modifico contrato de  cliente'.$cliente->NOM_CLI.' '.$cliente->APE_CLI);
        return response()->json('Contrato Editado');
    }

    

    public function pdfTvContrato($id_con){
        $contrato=Contrato::join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
        ->join('sucursal','sucursal.ID_SUC','=','contrato.ID_SUC')
        ->join('localidad','localidad.ID_LOC','=','sucursal.ID_LOC')
        ->where('ID_CON',$id_con)
        ->first();
        $pdf = PDF::setPaper('LETTER', 'portrait')->loadView('pdf.ContratoTv', compact('contrato'));
        return $pdf->stream('CONTRATO TV.pdf');
    }

    public function pdfWifiContrato($id_con){
        $contrato=Contrato::join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
        ->join('sucursal','sucursal.ID_SUC','=','contrato.ID_SUC')
        ->join('localidad','localidad.ID_LOC','=','sucursal.ID_LOC')
        ->where('ID_CON',$id_con)
        ->first();
        $pdf = PDF::setPaper('LETTER', 'portrait')->loadView('pdf.ContratoWifi', compact('contrato'));
        return $pdf->stream('CONTRATO WIFI.pdf');
    }

    public function activa(Request $request){
        $contrato=Contrato::find($request->id_con);
        if ($request->fec_ini > Carbon::now()->format('Y-m-d')) {
            return response()->json('La fecha no puede ser mayo que la fecha actual',500);
        }
        if ($request->fec_ini < $contrato->FEC_SOL) {
            return response()->json('La fecha no puede ser menor a la fecha de la solicitud',500);
        }
        $contrato->FEC_INI=$request->fec_ini;
        $contrato->HOR_INI=Carbon::now()->format('H:i:s');
        $contrato->EST_CON='ACTIVO';
        $contrato->save();
        mi_log('ACTIVA','Activo contrato: '.$contrato->COD_CON);
        return response()->json('El contrato se activo exitosamente');
    }

    public function baja(Request $request){
        $contrato=Contrato::find($request->id_con);        
        $deudas=$this->calculaDeudas($contrato->ID_CON);
        
        if (count($deudas)==0) {
            $contrato->FEC_FIN=Carbon::now()->format('Y-m-d');
            $contrato->HOR_FIN=Carbon::now()->format('H:i:s');
            $contrato->EST_CON='CANCELADO';
            $contrato->save();
        }
        $cliente=Cliente::find($contrato->ID_CLI);
        mi_log('BAJA','Dio baja contrato de  cliente'.$cliente->NOM_CLI.' '.$cliente->APE_CLI);
        return view('cliente.parcial.respuesta_baja', compact('deudas'))->render();
    }

    public function bajaForzosa(Request $request){
        $contrato=Contrato::find($request->id_con);
        $contrato->EST_CON='BAJA FORZOSA';
        $contrato->DEU_BF='SI';
        $contrato->FEC_BF=Carbon::now()->format('Y-m-d');
        $contrato->save();
        $cliente=Cliente::find($contrato->ID_CLI);
        mi_log('BAJA','Dio baja FORZOSA a contrato de  cliente'.$cliente->NOM_CLI.' '.$cliente->APE_CLI);
        echo '<div class="col-md-12 alert alert-success text-center"><h4><i class="fa fa-check-circle fa-2x"></i><br>BAJA FORZOSA EXITOSA</h4></div>';
    }

    public function recoge(Request $request){
        $contrato=Contrato::find($request->id_con);
        $estado='';
        if ($contrato->RCG_CON=='NO') {
            $estado='SI';
            $contrato->RCG_CON='SI';
        }else{
            $estado='NO';
            $contrato->RCG_CON='NO';
        }
        $contrato->save();
        return response()->json($estado);
    }
}
