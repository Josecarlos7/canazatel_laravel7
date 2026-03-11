<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePagoOtroTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pago_otro', function (Blueprint $table) {
            $table->id('ID_PO');
            $table->foreignId('ID_PAG');
            $table->string('DET_PO');
            $table->integer('CANT_PO')->nullable();
            $table->integer('MONTO_PO');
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
        Schema::dropIfExists('pago_otro');
    }
}
