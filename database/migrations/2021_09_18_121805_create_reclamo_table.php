<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReclamoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reclamo', function (Blueprint $table) {
            $table->id('ID_REC');
            $table->foreignId('ID_SUC');
            $table->foreignId('ID_CLI');
            $table->foreignId('ID_CON');
            $table->text('REC_REC');
            $table->date('FEC_REC');
            $table->time('HOR_REC');
            $table->string('EST_REC')->default('PENDIENTE');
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
        Schema::dropIfExists('reclamo');
    }
}
