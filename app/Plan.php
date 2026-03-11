<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $table='plan';
    protected $primaryKey='ID_PLAN';

    public static function validationStore($request){
		if (self::where('NOM_PLAN',$request->nom_plan)->exists()) {
			$error="Un plan con el nombre: ".$request->nom_plan." ya se encuentra registrado!";
			return $error;
		}
	}


    public function canales(){
    	return $this->hasMany('App\PlanCanal','ID_PLAN')->join('canal','canal.ID_CAN','=','plan_canal.ID_CAN');
    }
}
