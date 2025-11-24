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
        Schema::table('plaza', function (Blueprint $table) {
            $table->foreign('fk_tipo_personal', 'fk_plaza_tipo_personal')
                  ->references('id_tipo_personal')
                  ->on('tipo_personal')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plaza', function (Blueprint $table) {
            $table->dropForeign('fk_plaza_tipo_personal');
        });
    }
};
