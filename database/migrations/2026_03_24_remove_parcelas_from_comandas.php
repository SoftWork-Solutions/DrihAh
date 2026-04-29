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
        Schema::table('comandas', function (Blueprint $table) {
            if (Schema::hasColumn('comandas', 'valor_parcela')) {
                $table->dropColumn('valor_parcela');
            }
            if (Schema::hasColumn('comandas', 'quantidade_parcelas')) {
                $table->dropColumn('quantidade_parcelas');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('comandas', function (Blueprint $table) {
            $table->decimal('valor_parcela', 10, 2)->nullable()->after('sinal');
            $table->unsignedTinyInteger('quantidade_parcelas')->default(1)->after('valor_parcela');
        });
    }
};
