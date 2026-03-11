<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Sucursal;
use App\Cliente;
use App\Contrato;
use PDF;
use Auth;

class AsignacionController extends Controller
{
    public function index(){
    	if (Auth::user()->ID_SUC=='') {
           $sucursales=Sucursal::get(); 
        }else{
            $sucursales=Sucursal::where('ID_SUC',Auth::user()->ID_SUC)->get();
        }
    	return view('asignacion.index',compact('sucursales'));
    }

    public function clientes_pendientes($id_suc){
    	$sucursal=Sucursal::find($id_suc);
        $pendientes=Cliente::join('contrato','contrato.ID_CLI','=','cliente.ID_CLI')->where('cliente.ID_SUC',$id_suc)->where('EST_CON','PENDIENTE')->get();
        $asignados=Cliente::join('contrato','contrato.ID_CLI','=','cliente.ID_CLI')->where('cliente.ID_SUC',$id_suc)->where('EST_CON','ASIGNADO')->get();
    	echo view('asignacion.parcial.clientes_pendientes',compact('sucursal','pendientes','asignados'))->render();
    } 

    public function asigna(Request $request){

    	for ($i=0; $i < count($request->input('ch')) ; $i++) { 
    		$contrato=Contrato::find($request->input('ch.'.$i));
    		$contrato->EST_CON='ASIGNADO';
    		$contrato->TXT_CON=$request->input('descripcion.'.$i);
    		$contrato->save();
    	}
    	return response()->json($request->id_suc);
    }

    public function pdf_asignacion($id_con){
    	$contrato=Contrato::join('sucursal','sucursal.ID_SUC','=','contrato.ID_SUC')
        ->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
    	->join('plan','plan.ID_PLAN','=','contrato.ID_PLAN')
    	->where('ID_CON',$id_con)
    	->first();
    	$pdf = PDF::setPaper('LETTER', 'portrait')->loadView('pdf.pdfAsignacion', compact('contrato'));
        return $pdf->stream('ORDEN DE TRABAJO INSTALACIÓN.pdf');
    }
    public function pdf_asignaciones($id_suc){
    	$contratos=Contrato::join('sucursal','sucursal.ID_SUC','=','contrato.ID_SUC')
        ->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
    	->join('plan','plan.ID_PLAN','=','contrato.ID_PLAN')
    	->where('contrato.ID_SUC',$id_suc)
    	->where('contrato.EST_CON','ASIGNADO')
    	->get();
    	$pdf = PDF::setPaper('LETTER', 'portrait')->loadView('pdf.pdfAsignaciones', compact('contratos'));
        return $pdf->stream('ORDENES DE TRABAJO INSTALACIÓN.pdf');
    }
}
