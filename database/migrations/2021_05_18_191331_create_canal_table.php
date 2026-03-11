<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCanalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('canal', function (Blueprint $table) {
            $table->id('ID_CAN');
            $table->string('NOM_CAN');
            $table->integer('NRO_CAN');
            $table->string('IMG_CAN');
            $table->string('NRO_DECO')->nullable();
            $table->string('NRO_TJTA')->nullable();
            $table->string('EMP_CAN')->nullable();
            $table->string('NAC_CAN')->nullable();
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
        Schema::dropIfExists('canal');
    }
}
