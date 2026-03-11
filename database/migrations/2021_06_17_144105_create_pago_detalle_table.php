<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePagoDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pago_detalle', function (Blueprint $table) {
            $table->id('ID_PD');
            $table->foreignId('ID_PAG');
            $table->integer('COD_PD');
            $table->integer('NRO_MES');
            $table->string('MES_PD');
            $table->integer('ANIO_PD');
            $table->double('PRE_PLAN_PD');
            $table->date('FEC_PD');
            $table->time('HOR_PD');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pago_detalle');
    }
}
