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
        Schema::create('plaza', function (Blueprint $table) {
            $table->increments('id_plaza');
            $table->string('descripcion');
            $table->integer('horas_semanales');
            $table->string('nivel_academico', 50);
            $table->decimal('salario_mensual', 10, 2);
            $table->integer('fk_tipo_personal')->nullable()->index('idx_plaza_tipo_personal');
            $table->boolean('activa')->nullable()->default(true)->index('idx_plaza_activa');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent();
        });

        // Agregar constraint de validación para PostgreSQL
        DB::statement('ALTER TABLE plaza ADD CONSTRAINT chk_plaza_horas_rango CHECK (horas_semanales >= 4 AND horas_semanales <= 40)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plaza');
    }
};
