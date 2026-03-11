<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sucursal extends Model
{
    protected $table='sucursal';
    protected $primaryKey='ID_SUC';

    public static function validationStore($request){
		if (self::where('NOM_SUC',$request->nom_suc)->exists()) {
			$error="Una Sucursal con el nombre: ".$request->nom_suc." ya se encuentra registrada!";
			return $error;
		}
	}

    public function planes(){
    	return $this->hasMany('App\SucursalPlan','ID_SUC')->join('plan','plan.ID_PLAN','=','sucursal_plan.ID_PLAN');
    }
}
