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
        Schema::create('phones', function (Blueprint $table) {
            $table->id();
            $table->string('phone_brand', 100)->nullable(false);
            $table->string('phone_model', 150)->nullable(false);
            $table->double('phone_price')->unsigned()->default(0);
            $table->integer('phone_display_size')->unsigned()->nullable();
            $table->boolean('phone_is_smartphone')->default(true);
            $table->timestamps();
            
            // Índices para mejorar performance
            $table->index('phone_brand');
            $table->index('phone_price');
            $table->index('phone_is_smartphone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phones');
    }
};
