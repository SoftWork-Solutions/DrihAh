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
        Schema::create('comanda_itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comanda_id')
                ->constrained('comandas')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->foreignId('servico_id')
                ->nullable()
                ->constrained('servicos')
                ->nullOnDelete()
                ->onUpdate('cascade');
            $table->string('nome_servico');
            $table->string('valor');
            $table->unsignedInteger('ordem')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comanda_itens');
    }
};
