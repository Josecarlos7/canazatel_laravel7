<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContratoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contrato', function (Blueprint $table) {
            $table->id('ID_CON');
            $table->foreignId('ID_CLI');
            $table->foreignId('ID_PLAN');
            $table->foreignId('ID_USU_ACT')->nullable();
            $table->date('FEC_SOL');
            $table->time('HOR_SOL');
            $table->date('FEC_ACT')->nullable();
            $table->time('HOR_ACT')->nullable();
            $table->string('EST_CON')->default('PENDIENTE');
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
        Schema::dropIfExists('contrato');
    }
}
