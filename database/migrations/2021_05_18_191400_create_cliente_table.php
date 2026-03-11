<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClienteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cliente', function (Blueprint $table) {
            $table->id('ID_CLI');
            $table->foreignId('ID_SUC');
            $table->foreignId('ID_LOC');
            $table->integer('COD_CLI');
            $table->string('NOM_CLI');
            $table->string('PAT_CLI');
            $table->string('MAT_CLI');
            $table->string('CI_CLI');
            $table->string('EXP_CLI');
            $table->string('CEL_CLI');
            $table->string('DIR_CLI');
            $table->string('TEL_CLI');
            $table->string('LAT_CLI');
            $table->string('LNG_CLI');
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
        Schema::dropIfExists('cliente');
    }
}
