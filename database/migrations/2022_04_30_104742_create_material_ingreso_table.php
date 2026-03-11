<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaterialIngresoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('material_ingreso', function (Blueprint $table) {
            $table->id('ID_MI');
            $table->foreignId('ID_USU');
            $table->integer('CNT_MI');
            $table->date('FEC_MI');
            $table->time('HOR_MI');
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
        Schema::dropIfExists('material_ingreso');
    }
}
