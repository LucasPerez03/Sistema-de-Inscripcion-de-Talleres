<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up(): void
{
    Schema::create('talleres', function (Blueprint $table) {
        $table->id();
        $table->foreignId('docente_id')->constrained('docentes');
        $table->string('nombre');
        $table->text('descripcion')->nullable();
        $table->string('categoria');
        $table->string('dia_semana');
        $table->time('hora_inicio');
        $table->unsignedSmallInteger('duracion_minutos');
        $table->unsignedTinyInteger('cupo');
        $table->decimal('precio', 10, 2);
        $table->date('fecha_inicio');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tallers');
    }
};
