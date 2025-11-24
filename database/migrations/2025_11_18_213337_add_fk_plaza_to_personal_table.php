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
        Schema::table('personal', function (Blueprint $table) {
            $table->integer('fk_plaza')->nullable()->after('tipo_personal')->index('idx_personal_plaza');

            $table->foreign('fk_plaza', 'fk_personal_plaza')
                  ->references('id_plaza')
                  ->on('plaza')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personal', function (Blueprint $table) {
            $table->dropForeign('fk_personal_plaza');
            $table->dropColumn('fk_plaza');
        });
    }
};
