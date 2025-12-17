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
        Schema::create('comandas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')
            ->constrained('clientes')
            ->onDelete('cascade')
            ->onUpdate('cascade');
            $table->foreignId('servico_id')
            ->constrained('servicos')
            ->onDelete('cascade')
            ->onUpdate('cascade');
            $table->string('preco_final');
            $table->string('sinal');
            $table->string('tipo_pagamento');
            $table->integer('status')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comandas');
    }
};
