<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Twilio\Rest\Client;
use App\Configuracion;
use App\Reclamo;
use App\Cliente;
use App\Contrato;
use App\Sucursal;
use Carbon\Carbon;
use Auth;

class ReclamoController extends Controller
{

	public function index(){
    	if (Auth::user()->ID_SUC=='') {
    	   $sucursales=Sucursal::get(); 
        }else{
            $sucursales=Sucursal::where('ID_SUC',Auth::user()->ID_SUC)->get();
        }
    	return view('web.reclamo.index',compact('sucursales'));
    }

    public function reclamos($id_suc){
    	$pendientes = Reclamo::where('reclamo.ID_SUC',$id_suc)
    	->join('contrato','contrato.ID_CON','=','reclamo.ID_CON')
    	->join('cliente','cliente.ID_CLI','=','reclamo.ID_CLI')
        ->where('EST_REC','PENDIENTE')
    	->get();
        $atendidos = Reclamo::where('reclamo.ID_SUC',$id_suc)
        ->join('contrato','contrato.ID_CON','=','reclamo.ID_CON')
        ->join('cliente','cliente.ID_CLI','=','reclamo.ID_CLI')
        ->where('EST_REC','ATENDIDO')
        ->get();
    	return view('web.reclamo.parcial.reclamos',compact('pendientes','atendidos','id_suc'))->render();
    }

    public function store(Request $request){
        $cliente=Cliente::where('CI_CLI',$request->ci_cli)->first();
        if (!$cliente) {
            return response()->json('USTED NO SE ENCUENTRA REGISTRADO EN CANAZATEL',500);
        }
    	$contrato=Contrato::where('contrato.ID_CLI',$cliente->ID_CLI)
    	->join('sucursal','sucursal.ID_SUC','=','contrato.ID_SUC')
        ->where('EST_CON','<>','CANCELADO')
    	->first();
    	if (!$contrato) {
    		return response()->json('NO TIENE NINGUN CONTRATO ACTIVO',500);
    	}
    	$mensaje="";
    	$mensaje.="       *RECLAMO DE CLIENTE* \n";
    	$mensaje.="\n";
    	$mensaje.="*SUCURSAL*: ".$contrato->NOM_SUC." \n";
    	$mensaje.="*CODIGO CONTRATO*: ".$contrato->COD_CON." \n";
    	$mensaje.="*CLIENTE*: ".$contrato->NOM_CLI." ".$contrato->APE_CLI." \n";
    	$mensaje.="*RECLAMO*: ".$request->rec_rec." \n";


    	//$this->enviarMensaje($mensaje);

    	$reclamo=new Reclamo;
    	$reclamo->ID_SUC=$contrato->ID_SUC;
    	$reclamo->ID_CLI=$contrato->ID_CLI;
    	$reclamo->ID_CON=$contrato->ID_CON;
    	$reclamo->REC_REC=$request->rec_rec;
    	$reclamo->FEC_REC=Carbon::now()->format('Y-m-d');
    	$reclamo->HOR_REC=Carbon::now()->format('H:i:s');
    	$reclamo->save();

    	return response()->json('Reclamo enviado');
    }


     public function enviarMensaje($mensaje){
    	$cnf=Configuracion::first();
		$twilio = new Client($sid, $token);

		$message = $twilio->messages
          ->create("whatsapp:+591".$cnf->NRO_CONTACTO, // to
           [
               "from" => "whatsapp:+14155238886",
               "body" => $mensaje
           ]
          );
		//print($message->sid);
          return true;
    }

    public function atender(Request $request){
        $reclamo=Reclamo::find($request->id_rec);
        $reclamo->EST_REC='ATENDIDO';
        $reclamo->save();
        return response()->json(true);
    }
}
