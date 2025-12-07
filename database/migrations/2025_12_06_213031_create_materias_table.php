<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMateriasTable extends Migration
{
    public function up()
    {
        Schema::create('materias', function (Blueprint $table) {
            $table->engine = "InnoDB";
            $table->bigIncrements('id');
            $table->string('nombre');
            $table->integer('semestre')->default(1);
            $table->bigInteger('carrera_id')->unsigned();
            $table->timestamps();

            $table->foreign('carrera_id')->references('id')->on('carreras')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('materias');
    }
}
