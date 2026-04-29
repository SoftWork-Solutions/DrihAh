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
        if (Schema::hasTable('entradas')) {
            Schema::drop('entradas');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('entradas')) {
            Schema::create('entradas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('comanda_id')
                    ->constrained('comandas')
                    ->onDelete('no action');
                $table->decimal('valor', 10, 2);
                $table->string('tipo_pagamento');
                $table->integer('parcelas')->nullable();
                $table->string('observacao')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }
};
