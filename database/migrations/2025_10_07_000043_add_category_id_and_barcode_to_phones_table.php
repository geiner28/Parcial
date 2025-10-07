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
        Schema::table('phones', function (Blueprint $table) {
            // Agregar llave foránea de categoría
            $table->foreignId('category_id')
                  ->after('id')
                  ->constrained('categories')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            
            // Agregar campo barcode sin valor por defecto
            $table->string('barcode', 50)
                  ->after('phone_model')
                  ->nullable(false);
            
            // Índices para mejorar performance
            $table->index('barcode');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('phones', function (Blueprint $table) {
            // Eliminar índice y llave foránea
            $table->dropForeign(['category_id']);
            $table->dropIndex(['barcode']);
            
            // Eliminar columnas
            $table->dropColumn(['category_id', 'barcode']);
        });
    }
};
