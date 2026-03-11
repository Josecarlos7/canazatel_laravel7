<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Sucursal;
use App\Cliente;
use App\SucursalPlan;
use Auth;
use Session;
use Carbon\Carbon;
use App\Traits\DeudaTrait;
use Illuminate\Support\Collection;
use PDF;

class AlertaController extends Controller
{
	use DeudaTrait;


	public function index(){
		if (Auth::user()->ID_SUC=='') {
			$sucursales=Sucursal::get(); 
		}else{
			$sucursales=Sucursal::where('ID_SUC',Auth::user()->ID_SUC)->get();
		}
		return view('alerta.index', compact('sucursales'));
	}
	public function deudores(Request $request){
		$sucursal=Sucursal::find($request->id_suc);
		if ($request->estado == 'ASIGNADOS') {
			$clientes=Cliente::join('contrato','contrato.ID_CLI','=','cliente.ID_CLI')
			->where('contrato.ID_SUC',$request->id_suc)
			->where('contrato.EST_CON','=','ASIGNADO')
			->get();
			echo view('alerta.parcial.asignados',compact('sucursal','clientes'))->render();
		}else{
			$clientes=Cliente::join('contrato','contrato.ID_CLI','=','cliente.ID_CLI')
			->where('contrato.ID_SUC',$request->id_suc)
			->where('contrato.EST_CON','<>','CANCELADO')
			->where('contrato.ID_PLAN',$request->estado)
			->get();
			$deudores = $this->deudoresTrait($clientes)->sortBy('dias_deuda', SORT_REGULAR, true);//ordena mostranto primero el array que tenga mas dias
			echo view('alerta.parcial.deudores',compact('sucursal','deudores'))->render();
		}
	}

	public function pdf_deudores($id_suc){
		$sucursal=Sucursal::find($id_suc);
		$clientes=Cliente::join('contrato','contrato.ID_CLI','=','cliente.ID_CLI')->where('contrato.ID_SUC',$id_suc)->where('contrato.EST_CON','<>','CANCELADO')->get();
		$deudores = $this->deudoresTrait($clientes)->sortBy('dias_deuda', SORT_REGULAR, true);//ordena mostranto primero el array que tenga mas dias
		$pdf = PDF::setPaper('LETTER', 'portrait')->loadView('pdf.deudores', compact('sucursal','clientes','deudores'));
        return $pdf->stream('DEUDORES.pdf');
	}

	public function pdf_asignados($id_suc){
		$sucursal=Sucursal::find($id_suc);
		$clientes=Cliente::join('contrato','contrato.ID_CLI','=','cliente.ID_CLI')
		->where('contrato.ID_SUC',$id_suc)
		->where('contrato.EST_CON','=','ASIGNADO')
		->get();
		$pdf = PDF::setPaper('LETTER', 'portrait')->loadView('pdf.asignados', compact('sucursal','clientes',));
        return $pdf->stream('ASIGNADOS.pdf');
	}
}
