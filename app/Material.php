<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $table='material';
    protected $primaryKey='ID_MAT';


    public static function validationStore($request){
		if (self::where('NOM_MAT',$request->nom_mat)->exists()) {
			$error="Un Material con el nombre: ".$request->nom_mat." ya se encuentra registrado!";
			return $error;
		}
	}
}
