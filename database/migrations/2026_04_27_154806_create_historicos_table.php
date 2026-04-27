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
        Schema::create('historicos', function (Blueprint $table) {
            $table->id();
            $table->string('nome_tabela', 255);
            $table->datetime('data_acao'); // Data e hora da ação
            $table->enum('tipo_acao', ['create', 'update', 'delete']);
            $table->string('descricao', 100); // Descricao da ação, deve ser definido a nível de código para cada ação específica
            $table->bigInteger('user_id') ; // ID do usuário que realizou a ação
            $table->string('user_nome', 255) ; // Nome atual do usuário que realizou a ação
            $table->longText('registro')->nullable(); // Registro completo da ação executada, armazenado como JSON
            $table->longText('anterior')->nullable(); // Registro anterior à ação, armazenado como JSON (apenas para update e delete)
            $table->text('justificativa')->nullable(); // Justificação da ação, preenchida pelo usuário no momento da ação, não é obrigatória para ação de criação, mas é para edição de roles, usuarios, permissoes, ORDENS DE SERVIÇO,  e exclusão desses fatores

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historicos');
    }
};
