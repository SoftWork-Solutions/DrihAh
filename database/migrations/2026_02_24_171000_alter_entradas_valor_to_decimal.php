<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('entradas')) {
            return;
        }

        DB::statement('ALTER TABLE entradas MODIFY valor DECIMAL(10,2) NOT NULL');
    }

    public function down(): void
    {
        if (!Schema::hasTable('entradas')) {
            return;
        }

        DB::statement('ALTER TABLE entradas MODIFY valor INT NOT NULL');
    }
};
