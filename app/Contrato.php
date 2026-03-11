<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Contrato extends Model
{
    protected $table='contrato';
    protected $primaryKey='ID_CON';


    public function convenio(){
    	return $this->hasMany('App\Convenio','ID_CON');
    }
}
