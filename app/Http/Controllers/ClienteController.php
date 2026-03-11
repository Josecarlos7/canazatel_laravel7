<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Configuracion;
use App\Cliente;
use App\Sucursal;
use App\Contrato;
use App\Pago;
use App\PagoDetalle;
use App\Convenio;
use App\SolicitudWeb;
use App\File;
use Auth;
use Carbon\Carbon;
use Session;
use PDF;

use App\Traits\DeudaTrait;


class ClienteController extends Controller
{
    
    use DeudaTrait;

    public function index(){
        if (Auth::user()->ID_SUC=='') {
    	   $sucursales=Sucursal::get(); 
        }else{
            $sucursales=Sucursal::where('ID_SUC',Auth::user()->ID_SUC)->get();
        }
    	return view('cliente.index',compact('sucursales'));
    }

    public function clientes($id_suc){
    	$sucursal=Sucursal::find($id_suc);
        $clientes=Cliente::where('ID_SUC',$id_suc)
        ->where('EST_CLI','ACTIVO')
        ->select('COD_CLI','NOM_CLI','APE_CLI','CI_CLI','DIR_CLI','ID_CLI')
        ->get();
        $clientes_inactivos=Cliente::where('ID_SUC',$id_suc)->where('EST_CLI','INACTIVO')->get();
    	echo view('cliente.parcial.clientes',compact('sucursal','clientes','clientes_inactivos'))->render();
    }

    public function nuevo($id_suc, $id_sw){
        $sw='';
        if ($id_sw!=0) {
            $sw=SolicitudWeb::find($id_sw);
        }
    	$sucursal=Sucursal::with('planes')->find($id_suc);
    	return view('cliente.nuevo',compact('sucursal','sw'));
    }

    public function store(Request $request){
    	if ($request->lat_cli=='') {
    		return response()->json('Debe elegir una ubicacion en el mapa',500);
    	}
        $sucursal=Sucursal::find($request->id_suc);
        $existe=Cliente::orWhere('CI_CLI',$request->ci_cli)->orWhere('COD_CLI',$request->num_cli.'-'.$sucursal->ABR_SUC)->first();
        if ($existe) {
            return response()->json(['existe',$existe]);
        }

    	$cliente= new Cliente;
    	$cliente->ID_SUC=$request->id_suc;
        $cliente->NUM_CLI=$request->num_cli;
        $cliente->ABR_SUC_CLI=$sucursal->ABR_SUC;
        $cliente->COD_CLI=$request->num_cli.'-'.$sucursal->ABR_SUC;
        $cliente->NOM_CLI=$request->nom_cli;
    	$cliente->APE_CLI=$request->ape_cli;
    	$cliente->CI_CLI=$request->ci_cli;
    	//$cliente->EXP_CLI=$request->exp_cli;
    	$cliente->CEL_CLI=$request->cel_cli;
    	$cliente->TEL_CLI=$request->tel_cli;
    	$cliente->CEL_CLI=$request->cel_cli;
        $cliente->DIR_CLI=$request->dir_cli;
        $cliente->DES_DIR=$request->des_dir;
        $cliente->FOT_CI=$request->fot_ci;
        $cliente->FOT_LUZ=$request->fot_luz;
        $cliente->FOT_AGU=$request->fot_agu;
        $cliente->NOM_PR=$request->nom_pr;
        $cliente->CI_PR=$request->ci_pr;
    	$cliente->CEL_PR=$request->cel_pr;
    	$cliente->LAT_CLI=$request->lat_cli;
    	$cliente->LNG_CLI=$request->lng_cli;
    	$cliente->save();
        mi_log('REGISTRO','Registro cliente '.$cliente->NOM_CLI.' '.$cliente->APE_CLI);
        return response()->json($cliente);
    }

    public function edita($id_cli){
        $cliente=Cliente::find($id_cli);
        $sucursal=Sucursal::with('planes')->find($cliente->ID_SUC);
        $files = File::where('ID_CLI',$id_cli)->get();
        return view('cliente.edita',compact('cliente','sucursal','files'));
    }

    public function actualiza(Request $request){
        $cliente= Cliente::find($request->id_cli);
        $sucursal=Sucursal::find($cliente->ID_SUC);
        if ($request->cod_ant != $request->num_cli.'-'.$sucursal->ABR_SUC) {
            if (Cliente::where('COD_CLI',$request->num_cli.'-'.$sucursal->ABR_SUC)->exists()) {
                Session::flash('error','Ya existe un cliente con el codigo: "'.$request->num_cli.'-'.$sucursal->ABR_SUC.'"');
                return redirect()->back();
            }
        }
        $cliente->NUM_CLI=$request->num_cli;
        $cliente->ABR_SUC_CLI=$sucursal->ABR_SUC;
        $cliente->COD_CLI=$request->num_cli.'-'.$sucursal->ABR_SUC;
        $cliente->NOM_CLI=$request->nom_cli;
        $cliente->APE_CLI=$request->ape_cli;
        $cliente->CI_CLI=$request->ci_cli;
        //$cliente->EXP_CLI=$request->exp_cli;
        $cliente->CEL_CLI=$request->cel_cli;
        $cliente->TEL_CLI=$request->tel_cli;
        $cliente->CEL_CLI=$request->cel_cli;
        $cliente->DIR_CLI=$request->dir_cli;
        $cliente->DES_DIR=$request->des_dir;
        $cliente->FOT_CI=$request->fot_ci;
        $cliente->FOT_LUZ=$request->fot_luz;
        $cliente->FOT_AGU=$request->fot_agu;
        $cliente->NOM_PR=$request->nom_pr;
        $cliente->CI_PR=$request->ci_pr;
        $cliente->CEL_PR=$request->cel_pr;
        $cliente->LAT_CLI=$request->lat_cli;
        $cliente->LNG_CLI=$request->lng_cli;
        $cliente->save();
        Session::flash('exito','Cliente Editado');
        mi_log('MODIFICO','Modifico cliente '.$cliente->NOM_CLI.' '.$cliente->APE_CLI);
        return redirect('/cliente');
    }

    public function elimina(Request $request){
        $cliente=Cliente::find($request->id_cli);
        $cliente->EST_CLI='INACTIVO';
        $cliente->COD_ATG=$cliente->COD_CLI;
        $cliente->COD_CLI=NULL;
        $cliente->save();
        mi_log('ELIMINO','Elimino cliente '.$cliente->NOM_CLI.' '.$cliente->APE_CLI);
        return response()->json($cliente->ID_SUC);

    }

    public function activa(Request $request){
        $cliente=Cliente::find($request->id_cli);
        $cliente->EST_CLI='ACTIVO';
        $cliente->save();
        return response()->json($cliente->ID_SUC);

    }

    public function informacion($id_cli){
        $cliente=Cliente::find($id_cli);
    	$sucursal=Sucursal::with('planes')->find($cliente->ID_SUC);
        $cnf=Configuracion::first();
    	return view('cliente.informacion',compact('cliente','sucursal','cnf'));
    }


    public function actual($id_cli){
        $pagos=0;
        $deudas=array();
        $alerta=array();
        
        $ultimo_pago=Pago::join('contrato','contrato.ID_CON','=','pago.ID_CON')
        ->where('ID_CLI',$id_cli)
        ->where('MOT_PAG','MENSUALIDAD')
        ->where('EST_CON','<>','CANCELADO')
        ->orderBy('ID_PAG','DESC')
        ->first();

        $cliente=Cliente::where('cliente.ID_CLI',$id_cli)
        ->join('contrato','contrato.ID_CLI','=','cliente.ID_CLI')
        ->where('EST_CON','<>','CANCELADO')
        ->first();

    	$activo=Contrato::join('plan','plan.ID_PLAN','=','contrato.ID_PLAN')
        ->with('convenio')
        ->where('ID_CLI',$id_cli)
        ->where('EST_CON','<>','CANCELADO')
        ->first();
        if ($activo) {
            $alerta=$this->deudorTrait($cliente);
            $pagos=Pago::leftJoin('pago_detalle','pago_detalle.ID_PAG','=','pago.ID_PAG')->with('detalles')
            ->where('ID_CON',$activo->ID_CON)
            ->select('pago_detalle.ID_PD','pago.ID_PAG','pago.MOT_PAG','pago_detalle.ANIO_PD','pago_detalle.MES_PD','pago_detalle.ID_PD','pago_detalle.FTR_PD')
            ->orderBy('pago.ID_PAG','DESC')
            ->get();
            $deudas=$this->calculaDeudas($activo->ID_CON);
        }
        echo view('cliente.parcial.actual',compact('activo','pagos','ultimo_pago','deudas','alerta'))->render();
    }

    public function historial($id_cli){
        $alerta=array();
        $cliente=Cliente::where('cliente.ID_CLI',$id_cli)
        ->join('contrato','contrato.ID_CLI','=','cliente.ID_CLI')
        ->where('EST_CON','<>','CANCELADO')
        ->first();
        $activo=Contrato::where('ID_CLI',$id_cli)->where('EST_CON','<>','CANCELADO')->first();
        $contratos=Contrato::where('ID_CLI',$id_cli)->join('plan','plan.ID_PLAN','=','contrato.ID_PLAN')->orderBy('ID_CON','DESC')->get();
        if ($activo) {
            $alerta=$this->deudorTrait($cliente);
        }
        echo view('cliente.parcial.historial',compact('contratos','alerta'))->render();
    }

    public function pagos($id_con){
        $pagos=Pago::leftJoin('pago_detalle','pago_detalle.ID_PAG','=','pago.ID_PAG')
        ->where('ID_CON',$id_con)
        ->select('pago.ID_PAG','pago.MOT_PAG','pago_detalle.ANIO_PD','pago_detalle.MES_PD','pago_detalle.ID_PD')
        ->orderBy('pago.ID_PAG','DESC')
        ->get();
        return view('cliente.parcial.pagos',compact('pagos'))->render();
    }

    public function cliente_pdf($id_cli){
        $cliente=Cliente::where('ID_CLI',$id_cli)->join('sucursal','sucursal.ID_SUC','=','cliente.ID_SUC')->first();
        $pdf = PDF::setPaper('LETTER', 'portrait')->loadView('pdf.cliente', compact('cliente'));
        return $pdf->stream('CLIENTE.pdf');
    }

    public function factura($id_pd){
        $detalle=PagoDetalle::where('ID_PD',$id_pd)->first();
        if ($detalle->FTR_PD==0) {
            $detalle->FTR_PD=1;
        }else{
            $detalle->FTR_PD=0;
        }
        $detalle->save();
        return response()->json('Factura actualizada');
    }

    public function file(Request $request){
        $file = new File;
        $file->ID_CLI= $request->id_cli;
        $file->TIP_FILE= $request->tip_file;
        if ($request->img_file!='') {
            $imagen = $request->file('img_file');
            $extension = $request->file('img_file')->extension();
            $direccion=$imagen->storeAs('img/FILES','FILE-'.Carbon::now()->format('Y-m-d_H-i-s').'.'.$extension,'mi_public');
            $file->URL_FILE=$direccion; 
        }
        $file->save();
        Session::flash('exito','Imagen guardada exitosamente');
        return redirect()->back();
    }

}
