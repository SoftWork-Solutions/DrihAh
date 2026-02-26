<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('servicos') || !Schema::hasTable('comandas') || !Schema::hasTable('comanda_itens')) {
            return;
        }

        Schema::table('servicos', function (Blueprint $table) {
            $table->decimal('preco_decimal', 10, 2)->nullable()->after('preco');
        });

        Schema::table('comandas', function (Blueprint $table) {
            $table->decimal('preco_final_decimal', 10, 2)->nullable()->after('preco_final');
            $table->decimal('sinal_decimal', 10, 2)->nullable()->after('sinal');
        });

        Schema::table('comanda_itens', function (Blueprint $table) {
            $table->decimal('valor_decimal', 10, 2)->nullable()->after('valor');
        });

        foreach (DB::table('servicos')->select('id', 'preco')->cursor() as $servico) {
            DB::table('servicos')->where('id', $servico->id)->update([
                'preco_decimal' => $this->toDecimal($servico->preco),
            ]);
        }

        foreach (DB::table('comandas')->select('id', 'preco_final', 'sinal')->cursor() as $comanda) {
            DB::table('comandas')->where('id', $comanda->id)->update([
                'preco_final_decimal' => $this->toDecimal($comanda->preco_final),
                'sinal_decimal' => $this->toDecimal($comanda->sinal),
            ]);
        }

        foreach (DB::table('comanda_itens')->select('id', 'valor')->cursor() as $item) {
            DB::table('comanda_itens')->where('id', $item->id)->update([
                'valor_decimal' => $this->toDecimal($item->valor),
            ]);
        }

        Schema::table('servicos', function (Blueprint $table) {
            $table->dropColumn('preco');
        });

        Schema::table('comandas', function (Blueprint $table) {
            $table->dropColumn(['preco_final', 'sinal']);
        });

        Schema::table('comanda_itens', function (Blueprint $table) {
            $table->dropColumn('valor');
        });

        Schema::table('servicos', function (Blueprint $table) {
            $table->renameColumn('preco_decimal', 'preco');
        });
        Schema::table('servicos', function (Blueprint $table) {
            $table->decimal('preco', 10, 2)->nullable(false)->change();
        });

        Schema::table('comandas', function (Blueprint $table) {
            $table->renameColumn('preco_final_decimal', 'preco_final');
            $table->renameColumn('sinal_decimal', 'sinal');
        });
        Schema::table('comandas', function (Blueprint $table) {
            $table->decimal('preco_final', 10, 2)->nullable(false)->change();
            $table->decimal('sinal', 10, 2)->nullable()->change();
        });

        Schema::table('comanda_itens', function (Blueprint $table) {
            $table->renameColumn('valor_decimal', 'valor');
        });
        Schema::table('comanda_itens', function (Blueprint $table) {
            $table->decimal('valor', 10, 2)->nullable(false)->change();
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('servicos') || !Schema::hasTable('comandas') || !Schema::hasTable('comanda_itens')) {
            return;
        }

        Schema::table('servicos', function (Blueprint $table) {
            $table->string('preco_texto')->nullable()->after('preco');
        });

        Schema::table('comandas', function (Blueprint $table) {
            $table->string('preco_final_texto')->nullable()->after('preco_final');
            $table->string('sinal_texto')->nullable()->after('sinal');
        });

        Schema::table('comanda_itens', function (Blueprint $table) {
            $table->string('valor_texto')->nullable()->after('valor');
        });

        foreach (DB::table('servicos')->select('id', 'preco')->cursor() as $servico) {
            DB::table('servicos')->where('id', $servico->id)->update([
                'preco_texto' => $this->formatMoney((float) $servico->preco),
            ]);
        }

        foreach (DB::table('comandas')->select('id', 'preco_final', 'sinal')->cursor() as $comanda) {
            DB::table('comandas')->where('id', $comanda->id)->update([
                'preco_final_texto' => $this->formatMoney((float) $comanda->preco_final),
                'sinal_texto' => $comanda->sinal !== null ? $this->formatMoney((float) $comanda->sinal) : null,
            ]);
        }

        foreach (DB::table('comanda_itens')->select('id', 'valor')->cursor() as $item) {
            DB::table('comanda_itens')->where('id', $item->id)->update([
                'valor_texto' => $this->formatMoney((float) $item->valor),
            ]);
        }

        Schema::table('servicos', function (Blueprint $table) {
            $table->dropColumn('preco');
        });

        Schema::table('comandas', function (Blueprint $table) {
            $table->dropColumn(['preco_final', 'sinal']);
        });

        Schema::table('comanda_itens', function (Blueprint $table) {
            $table->dropColumn('valor');
        });

        Schema::table('servicos', function (Blueprint $table) {
            $table->renameColumn('preco_texto', 'preco');
        });
        Schema::table('servicos', function (Blueprint $table) {
            $table->string('preco')->nullable(false)->change();
        });

        Schema::table('comandas', function (Blueprint $table) {
            $table->renameColumn('preco_final_texto', 'preco_final');
            $table->renameColumn('sinal_texto', 'sinal');
        });
        Schema::table('comandas', function (Blueprint $table) {
            $table->string('preco_final')->nullable(false)->change();
            $table->string('sinal')->nullable()->change();
        });

        Schema::table('comanda_itens', function (Blueprint $table) {
            $table->renameColumn('valor_texto', 'valor');
        });
        Schema::table('comanda_itens', function (Blueprint $table) {
            $table->string('valor')->nullable(false)->change();
        });
    }

    private function toDecimal($value): float
    {
        $raw = trim((string) ($value ?? '0'));

        if ($raw === '') {
            return 0.0;
        }

        $clean = preg_replace('/[^\d,.-]/', '', $raw);

        if ($clean === null || $clean === '') {
            return 0.0;
        }

        if (str_contains($clean, ',') && str_contains($clean, '.')) {
            if (strrpos($clean, ',') > strrpos($clean, '.')) {
                $clean = str_replace('.', '', $clean);
                $clean = str_replace(',', '.', $clean);
            } else {
                $clean = str_replace(',', '', $clean);
            }
        } elseif (str_contains($clean, ',')) {
            $clean = str_replace('.', '', $clean);
            $clean = str_replace(',', '.', $clean);
        }

        return round((float) $clean, 2);
    }

    private function formatMoney(float $value): string
    {
        return 'R$ ' . number_format($value, 2, ',', '.');
    }
};
