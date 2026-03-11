<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Excel;
use App\Cliente;
use Session;
use App\Sucursal;

class BulkController extends Controller
{
    public function index(){
    	$sucursales=Sucursal::get();
    	return view('bulk.index', compact('sucursales'));
    }

    public function store(Request $request){
    	$sucursal=Sucursal::find($request->id_suc);
    	$archivo = $request->file('file');
        $datos = Excel::toArray(collect([]), $archivo);
        

        $tab=10;  // tabs


        $column_n=count($datos[$tab]); //the parameter zero is the number to tab selected in the file
        $contador=0;


        for ($i=0; $i < $column_n ; $i++) { //begin in one to jump the header
                //echo "NRO: ".$i." -  APELLIDOS: ".$datos[0][$i][2].'<br>';//the first parameter is the tab, te second is the number row, the third is the letter column
                $cliente=new Cliente;
                $cliente->ID_SUC=$request->id_suc;
                $cliente->NUM_CLI= strtoupper( $datos[$tab][$i][0] );
                $cliente->COD_CLI= strtoupper( $datos[$tab][$i][0] ).'-'.$sucursal->ABR_SUC;
                $cliente->NOM_CLI= strtoupper( $datos[$tab][$i][1] );
                $cliente->APE_CLI= strtoupper( $datos[$tab][$i][2] );
                $cliente->CI_CLI= strtoupper( $datos[$tab][$i][3] );
                $cliente->TEL_CLI=$datos[$tab][$i][4];
                $cliente->CEL_CLI=$datos[$tab][$i][5];
                $cliente->DIR_CLI= strtoupper( $datos[$tab][$i][6] );
                $cliente->LAT_CLI=$sucursal->LAT_SUC;
                $cliente->LNG_CLI=$sucursal->LNG_SUC;
                $cliente->save();
                $contador++;
            }


        // if ($sucursal->ID_SUC==1) { //PALOS BLANCOS
        //     for ($i=0; $i < $column_n ; $i++) { //begin in one to jump the header
        //         //echo "NRO: ".$i." -  APELLIDOS: ".$datos[0][$i][2].'<br>';//the first parameter is the tab, te second is the number row, the third is the letter column
        //         $cliente=new Cliente;
        //         $cliente->ID_SUC=$request->id_suc;
        //         $cliente->NUM_CLI= strtoupper( $datos[0][$i][1] );
        //         $cliente->COD_CLI= strtoupper( $datos[0][$i][1] ).'-'.$sucursal->ABR_SUC;
        //         $cliente->NOM_CLI= strtoupper( $datos[0][$i][3] );
        //         $cliente->APE_CLI= strtoupper( $datos[0][$i][2] );
        //         $cliente->CI_CLI= strtoupper( $datos[0][$i][4] );
        //         $cliente->CEL_CLI=$datos[0][$i][7];
        //         $cliente->DIR_CLI= strtoupper( $datos[0][$i][8] );
        //         $cliente->TEL_CLI=NULL;
        //         $cliente->LAT_CLI=$sucursal->LAT_SUC;
        //         $cliente->LNG_CLI=$sucursal->LNG_SUC;
        //         $cliente->save();
        //         $contador++;
        //     }
        // }
        // if ($sucursal->ID_SUC==2) { //SAN BORJA
        //     for ($i=0; $i < $column_n ; $i++) { //begin in one to jump the header
        //         //echo "NRO: ".$i." -  APELLIDOS: ".$datos[0][$i][2].'<br>';//the first parameter is the tab, te second is the number row, the third is the letter column
        //         $cliente=new Cliente;
        //         $cliente->ID_SUC=$request->id_suc;
        //         $cliente->NUM_CLI= strtoupper( $datos[0][$i][0] );
        //         $cliente->COD_CLI= strtoupper( $datos[0][$i][0] ).'-'.$sucursal->ABR_SUC;
        //         $cliente->NOM_CLI= strtoupper( $datos[0][$i][4] );
        //         $cliente->APE_CLI= strtoupper( $datos[0][$i][3] );
        //         $cliente->CI_CLI= strtoupper( $datos[0][$i][5] );
        //         $cliente->CEL_CLI=$datos[0][$i][8];
        //         $cliente->DIR_CLI= strtoupper( $datos[0][$i][9] );
        //         $cliente->TEL_CLI=NULL;
        //         $cliente->LAT_CLI=$sucursal->LAT_SUC;
        //         $cliente->LNG_CLI=$sucursal->LNG_SUC;
        //         $cliente->save();
        //         $contador++;
        //     }
        // }
        // if ($sucursal->ID_SUC==3) { //RRURRENABAQUE
        //     for ($i=0; $i < $column_n ; $i++) { //begin in one to jump the header
        //         //echo "NRO: ".$i." -  APELLIDOS: ".$datos[0][$i][2].'<br>';//the first parameter is the tab, te second is the number row, the third is the letter column
        //         $cliente=new Cliente;
        //         $cliente->ID_SUC=$request->id_suc;
        //         $cliente->NUM_CLI= strtoupper( $datos[0][$i][0] );
        //         $cliente->COD_CLI= strtoupper( $datos[0][$i][0] ).'-'.$sucursal->ABR_SUC;
        //         $cliente->NOM_CLI= strtoupper( $datos[0][$i][3] );
        //         $cliente->APE_CLI= strtoupper( $datos[0][$i][2] );
        //         $cliente->CI_CLI= strtoupper( $datos[0][$i][5] );
        //         $cliente->CEL_CLI=$datos[0][$i][11];
        //         $cliente->DIR_CLI= strtoupper( $datos[0][$i][12] );
        //         $cliente->TEL_CLI=NULL;
        //         $cliente->LAT_CLI=$sucursal->LAT_SUC;
        //         $cliente->LNG_CLI=$sucursal->LNG_SUC;
        //         $cliente->save();
        //         $contador++;
        //     }
        // }
        // if ($sucursal->ID_SUC==4) { //SAN BUENA AVENTURA
        //     for ($i=0; $i < $column_n ; $i++) { //begin in one to jump the header
        //         //echo "NRO: ".$i." -  APELLIDOS: ".$datos[0][$i][2].'<br>';//the first parameter is the tab, te second is the number row, the third is the letter column
        //         $cliente=new Cliente;
        //         $cliente->ID_SUC=$request->id_suc;
        //         $cliente->NUM_CLI= strtoupper( $datos[0][$i][1] );
        //         $cliente->COD_CLI= strtoupper( $datos[0][$i][1] ).'-'.$sucursal->ABR_SUC;
        //         $cliente->NOM_CLI= strtoupper( $datos[0][$i][6] );
        //         $cliente->APE_CLI= strtoupper( $datos[0][$i][5] );
        //         $cliente->CI_CLI= strtoupper( $datos[0][$i][9] );
        //         $cliente->CEL_CLI=$datos[0][$i][13];
        //         $cliente->DIR_CLI= strtoupper( $datos[0][$i][14] );
        //         $cliente->TEL_CLI=NULL;
        //         $cliente->LAT_CLI=$sucursal->LAT_SUC;
        //         $cliente->LNG_CLI=$sucursal->LNG_SUC;
        //         $cliente->save();
        //         $contador++;
        //     }
        // }
        // if ($sucursal->ID_SUC==5) { //YUCUMO
        //     for ($i=0; $i < $column_n ; $i++) { //begin in one to jump the header
        //         //echo "NRO: ".$i." -  APELLIDOS: ".$datos[0][$i][2].'<br>';//the first parameter is the tab, te second is the number row, the third is the letter column
        //         $cliente=new Cliente;
        //         $cliente->ID_SUC=$request->id_suc;
        //         $cliente->NUM_CLI= strtoupper( $datos[0][$i][1] );
        //         $cliente->COD_CLI= strtoupper( $datos[0][$i][1] ).'-'.$sucursal->ABR_SUC;
        //         $cliente->NOM_CLI= strtoupper( $datos[0][$i][4] );
        //         $cliente->APE_CLI= strtoupper( $datos[0][$i][3] );
        //         $cliente->CI_CLI= strtoupper( $datos[0][$i][6] );
        //         $cliente->CEL_CLI=$datos[0][$i][7];
        //         $cliente->DIR_CLI= strtoupper( $datos[0][$i][8] );
        //         $cliente->TEL_CLI=NULL;
        //         $cliente->LAT_CLI=$sucursal->LAT_SUC;
        //         $cliente->LNG_CLI=$sucursal->LNG_SUC;
        //         $cliente->save();
        //         $contador++;
        //     }
        // }
        // if ($sucursal->ID_SUC==6) { //REYES
        //     for ($i=0; $i < $column_n ; $i++) { //begin in one to jump the header
        //         //echo "NRO: ".$i." -  APELLIDOS: ".$datos[0][$i][2].'<br>';//the first parameter is the tab, te second is the number row, the third is the letter column
        //         $cliente=new Cliente;
        //         $cliente->ID_SUC=$request->id_suc;
        //         $cliente->NUM_CLI= strtoupper( $datos[0][$i][0] );
        //         $cliente->COD_CLI= strtoupper( $datos[0][$i][0] ).'-'.$sucursal->ABR_SUC;
        //         $cliente->NOM_CLI= strtoupper( $datos[0][$i][2] );
        //         $cliente->APE_CLI= strtoupper( $datos[0][$i][1] );
        //         $cliente->CI_CLI= strtoupper( $datos[0][$i][3] );
        //         $cliente->CEL_CLI=$datos[0][$i][11];
        //         $cliente->DIR_CLI= strtoupper( $datos[0][$i][12] );
        //         $cliente->TEL_CLI=NULL;
        //         $cliente->LAT_CLI=$sucursal->LAT_SUC;
        //         $cliente->LNG_CLI=$sucursal->LNG_SUC;
        //         $cliente->save();
        //         $contador++;
        //     }
        // }
        // if ($sucursal->ID_SUC==7) { //SANTA ROSA
        //     for ($i=0; $i < $column_n ; $i++) { //begin in one to jump the header
        //         $cliente=new Cliente;
        //         $cliente->ID_SUC=$request->id_suc;
        //         $cliente->COD_CLI= strtoupper( $datos[0][$i][1] ).'-'.$sucursal->ABR_SUC;
        //         $cliente->NOM_CLI= strtoupper( $datos[0][$i][3] );
        //         $cliente->APE_CLI= strtoupper( $datos[0][$i][2] );
        //         $cliente->CI_CLI= strtoupper( $datos[0][$i][4] );
        //         $cliente->CEL_CLI=$datos[0][$i][5];
        //         $cliente->DIR_CLI= strtoupper( $datos[0][$i][6] );
        //         $cliente->TEL_CLI=NULL;
        //         $cliente->LAT_CLI=$sucursal->LAT_SUC;
        //         $cliente->LNG_CLI=$sucursal->LNG_SUC;
        //         $cliente->save();
        //         $contador++;
        //     }
        // }
        // if ($sucursal->ID_SUC==8) { //SAN IGNACIO
        //     for ($i=0; $i < $column_n ; $i++) { //begin in one to jump the header
        //         //echo "NRO: ".$i." -  APELLIDOS: ".$datos[0][$i][2].'<br>';//the first parameter is the tab, te second is the number row, the third is the letter column
        //         $cliente=new Cliente;
        //         $cliente->ID_SUC=$request->id_suc;
        //         $cliente->NUM_CLI= strtoupper( $datos[0][$i][0] );
        //         $cliente->COD_CLI= strtoupper( $datos[0][$i][0] ).'-'.$sucursal->ABR_SUC;
        //         $cliente->NOM_CLI= strtoupper( $datos[0][$i][3] );
        //         $cliente->APE_CLI= strtoupper( $datos[0][$i][2] );
        //         $cliente->CI_CLI= strtoupper( $datos[0][$i][5] );
        //         $cliente->CEL_CLI=$datos[0][$i][9];
        //         $cliente->DIR_CLI= strtoupper( $datos[0][$i][10] );
        //         $cliente->TEL_CLI=NULL;
        //         $cliente->LAT_CLI=$sucursal->LAT_SUC;
        //         $cliente->LNG_CLI=$sucursal->LNG_SUC;
        //         $cliente->save();
        //         $contador++;
        //     }
        // }
            
        Session::flash('exito','Se registraron '.$contador.' Clientes nuevos desde Excel');
        return redirect()->back();
    }
}
