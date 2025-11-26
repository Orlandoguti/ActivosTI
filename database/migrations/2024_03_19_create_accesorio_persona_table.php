<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccesorioPersonaTable extends Migration
{
    public function up()
    {
        Schema::create('accesorio_persona', function (Blueprint $table) {
            $table->id();
            $table->foreignId('persona_id')->constrained('personas')->onDelete('cascade');
            $table->foreignId('accesorio_id')->constrained('accesorios')->onDelete('cascade');
            $table->date('fecha_asignacion');
            $table->date('fecha_desasignacion')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('accesorio_persona');
    }
} 