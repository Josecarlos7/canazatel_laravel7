<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSolicitudTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('solicitud', function (Blueprint $table) {
            $table->id('ID_SOL');
            $table->foreignId('ID_USU');
            $table->foreignId('ID_SUC');
            $table->foreignId('ID_MAT');
            $table->integer('CANT_SOL');
            $table->date('FEC_SOL');
            $table->time('HOR_SOL');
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
        Schema::dropIfExists('solicitud');
    }
}
