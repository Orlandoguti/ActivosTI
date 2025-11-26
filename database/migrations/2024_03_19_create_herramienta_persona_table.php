<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHerramientaPersonaTable extends Migration
{
    public function up()
    {
        Schema::create('herramienta_persona', function (Blueprint $table) {
            $table->id();
            $table->foreignId('persona_id')->constrained('personas')->onDelete('cascade');
            $table->foreignId('herramienta_id')->constrained('herramientas')->onDelete('cascade');
            $table->date('fecha_asignacion');
            $table->date('fecha_desasignacion')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('herramienta_persona');
    }
} 