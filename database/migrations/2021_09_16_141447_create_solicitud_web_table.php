<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSolicitudWebTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('solicitud_web', function (Blueprint $table) {
            $table->id('ID_SW');
            $table->string('NOM_SW');
            $table->string('APE_SW');
            $table->string('CI_SW');
            $table->string('TEL_SW')->nullable();;
            $table->string('CEL_SW')->nullable();;
            $table->string('DIR_SW');
            $table->text('DES_SW')->nullable();
            $table->string('LAT_SW');
            $table->string('LNG_SW');
            $table->string('EST_SW')->default('PENDIENTE');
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
        Schema::dropIfExists('solicitud_web');
    }
}
