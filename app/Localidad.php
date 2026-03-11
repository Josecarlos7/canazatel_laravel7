<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Localidad extends Model
{
	protected $table='localidad';
	protected $primaryKey='ID_LOC';

	public static function validationStore($request){
		if (self::where('NOM_LOC',$request->nom_loc)->exists()) {
			$error="Una localidad con el nombre: ".$request->nom_loc." ya se encuentra registrado!";
			return $error;
		}
	}
}
