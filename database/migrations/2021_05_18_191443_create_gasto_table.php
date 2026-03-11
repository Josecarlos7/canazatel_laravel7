<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGastoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gasto', function (Blueprint $table) {
            $table->id('ID_GAS');
            $table->foreignId('ID_USU');
            $table->foreignId('ID_SUC');
            $table->text('MOT_GAS');
            $table->double('CANT_GAS');
            $table->date('FEC_GAS');
            $table->time('HOR_GAS');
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
        Schema::dropIfExists('gasto');
    }
}
