<div id="grafico3" style="min-width: 800px; height: 400px; max-width: 800px; margin: 0 auto"></div>
<script type="text/javascript">

	$(function () {
		$('#grafico3').highcharts({

			chart: {
        type: 'line'
    },
    title: {
        text: 'Reportes segun el mes'
    },
    subtitle: {
        text: 'AÑO: '+{{$request->anio}}
    },
    xAxis: {
        categories: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic']
    },
    yAxis: {
        title: {
            text: 'Monto en Bs.'
        }
    },
    plotOptions: {
        line: {
            dataLabels: {
                enabled: true
            },
            enableMouseTracking: false
        }
    },
    series: [{
        name: 'INGRESOS',
        data: [
        @for ($i = 1; $i <13 ; $i++)
        @php
        $t_ingresos=0; 
		$ingresos=\App\Pago::join('contrato','contrato.ID_CON','=','pago.ID_CON')
	    ->join('cliente','cliente.ID_CLI','=','contrato.ID_CLI')
        ->where('MOT_PAG','NOT LIKE','%DESCUENTO%')
	    ->whereMonth('FEC_PAG',$i)
	    ->whereYear('FEC_PAG',$request->anio)
	    ->with('detalles')
	    ->with('otros')
	    ->get();
	    foreach ($ingresos as $ingreso) {
        	$subtotal_detalles=0; $subtotal_otros=0;
        	if (count($ingreso->detalles)!=0) {
        		foreach ($ingreso->detalles as $detalle) {
        			$subtotal_detalles=$subtotal_detalles+$detalle->MONTO_PD;
        		}
        	}
        	if (count($ingreso->otros)!=0) {
        		foreach ($ingreso->otros as $otro) {
        			$subtotal_otros=$subtotal_otros+$otro->MONTO_PO;
        		}
        	}
        	$t_ingresos=$t_ingresos+$subtotal_detalles+$subtotal_otros;
        }
        @endphp
        {{$t_ingresos}},
        @endfor
        ]
    }, {
        name: 'EGRESOS',
        data: [
        @for ($i = 1; $i <13 ; $i++)
        @php
        $t_egresos=0;
		$egresos=\App\Gasto::whereMonth('FEC_GAS',$i)
		->whereYear('FEC_GAS',$request->anio)
        ->join('sucursal','sucursal.ID_SUC','=','gasto.ID_SUC')
        ->orderBy('ID_GAS','ASC')
        ->get();
		foreach ($egresos as $egreso) {
			$t_egresos=$t_egresos+$egreso->CANT_GAS;
		}
        @endphp
        {{$t_egresos}},
        @endfor
        ]
    }]

		});
	});
</script>