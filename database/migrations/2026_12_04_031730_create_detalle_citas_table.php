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
        Schema::create('detalle_citas', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
            $table->id();
            $table->unsignedBigInteger('cita_id');
            $table->unsignedBigInteger('tratamiento_id');
            $table->decimal('precio', 8, 2);
            $table->foreign('cita_id')
                ->references('id')
                ->on('citas')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('tratamiento_id')
                ->references('id')
                ->on('tratamientos')
                ->onUpdate('cascade')
                ->onDelete('restrict');
            $table->unique(['cita_id', 'tratamiento_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_citas');
    }
};