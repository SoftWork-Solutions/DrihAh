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
        Schema::create('recebimentos_recorrentes', function (Blueprint $table) {
            $table->id();
            $table->string('descricao', 255)->nullable();
            $table->decimal('total', 10, 2);
            $table->string('tipo_pagamento')->default('dinheiro');
            $table->integer('qtd_parcelas')->default(1);
            $table->decimal('valor_parcela', 10, 2);
            $table->date('data_encerramento_recorrencia')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recebimentos_recorrentes');
    }
};
