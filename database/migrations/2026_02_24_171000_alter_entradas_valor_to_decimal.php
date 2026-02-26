<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('entradas')) {
            return;
        }

        Schema::table('entradas', function (Blueprint $table) {
            $table->decimal('valor', 10, 2)->nullable(false)->change();
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('entradas')) {
            return;
        }

        Schema::table('entradas', function (Blueprint $table) {
            $table->integer('valor')->nullable(false)->change();
        });
    }
};
