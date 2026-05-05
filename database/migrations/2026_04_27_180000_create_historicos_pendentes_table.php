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
        Schema::create('historicos_pendentes', function (Blueprint $table): void {
            $table->id();
            $table->longText('payload');
            $table->text('erro')->nullable();
            $table->unsignedInteger('tentativas')->default(0);
            $table->dateTime('proxima_tentativa_em')->nullable()->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historicos_pendentes');
    }
};
