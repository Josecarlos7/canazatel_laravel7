<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $table='pago';
    protected $primaryKey='ID_PAG';

    public function detalles(){
    	return $this->hasMany('\App\PagoDetalle','ID_PAG');
    }
    public function otros(){
    	return $this->hasMany('\App\PagoOtro','ID_PAG');
    }
}
