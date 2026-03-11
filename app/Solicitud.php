<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    protected $table='solicitud';
    protected $primaryKey='ID_SOL';

    public function detalles(){
    	return $this->hasMany('\App\SolicitudMaterial','ID_SOL')->join('material','material.ID_MAT','=','solicitud_material.ID_MAT');
    }

}
