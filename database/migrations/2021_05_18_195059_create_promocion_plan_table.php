<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePromocionPlanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('promocion_plan', function (Blueprint $table) {
            $table->id('ID_PP');
            $table->foreignId('ID_PRM');
            $table->foreignId('ID_PLAN');
            $table->date('FEC_PP');
            $table->time('HOR_PP');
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
        Schema::dropIfExists('promocion_plan');
    }
}
