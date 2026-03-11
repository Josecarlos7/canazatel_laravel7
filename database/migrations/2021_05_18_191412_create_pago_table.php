<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePagoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pago', function (Blueprint $table) {
            $table->id('ID_PAG');
            $table->foreignId('ID_CON');
            $table->foreignId('ID_USU');
            $table->integer('NRO_MES');
            $table->string('MES_PAG');
            $table->integer('ANIO_PAG');
            $table->double('PRE_PLAN_PAG');
            $table->date('FEC_PAG');
            $table->time('HOR_PAG');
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
        Schema::dropIfExists('pago');
    }
}
