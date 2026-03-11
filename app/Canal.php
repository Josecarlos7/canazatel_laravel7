<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Canal extends Model
{
    protected $table='canal';
    protected $primaryKey='ID_CAN';


    public static function validationStore($request){
		if (self::where('NOM_CAN',$request->nom_can)->exists()) {
			$error="Un Canal con el nombre: ".$request->nom_can." ya se encuentra registrado!";
			return $error;
		}
	}
}
