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
        Schema::table('historicos', function (Blueprint $table): void {
            if (! Schema::hasColumn('historicos', 'user_nome')) {
                $table->string('user_nome', 255)->default('Sistema')->after('user_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('historicos', function (Blueprint $table): void {
            if (Schema::hasColumn('historicos', 'user_nome')) {
                $table->dropColumn('user_nome');
            }
        });
    }
};
