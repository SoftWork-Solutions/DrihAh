<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('servicos') || !Schema::hasTable('comandas') || !Schema::hasTable('comanda_itens')) {
            return;
        }

        DB::statement('ALTER TABLE servicos ADD COLUMN preco_decimal DECIMAL(10,2) NULL AFTER preco');
        DB::statement('ALTER TABLE comandas ADD COLUMN preco_final_decimal DECIMAL(10,2) NULL AFTER preco_final');
        DB::statement('ALTER TABLE comandas ADD COLUMN sinal_decimal DECIMAL(10,2) NULL AFTER sinal');
        DB::statement('ALTER TABLE comanda_itens ADD COLUMN valor_decimal DECIMAL(10,2) NULL AFTER valor');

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

        DB::statement('ALTER TABLE servicos DROP COLUMN preco');
        DB::statement('ALTER TABLE comandas DROP COLUMN preco_final');
        DB::statement('ALTER TABLE comandas DROP COLUMN sinal');
        DB::statement('ALTER TABLE comanda_itens DROP COLUMN valor');

        DB::statement('ALTER TABLE servicos CHANGE COLUMN preco_decimal preco DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE comandas CHANGE COLUMN preco_final_decimal preco_final DECIMAL(10,2) NOT NULL');
        DB::statement('ALTER TABLE comandas CHANGE COLUMN sinal_decimal sinal DECIMAL(10,2) NULL');
        DB::statement('ALTER TABLE comanda_itens CHANGE COLUMN valor_decimal valor DECIMAL(10,2) NOT NULL');
    }

    public function down(): void
    {
        if (!Schema::hasTable('servicos') || !Schema::hasTable('comandas') || !Schema::hasTable('comanda_itens')) {
            return;
        }

        DB::statement('ALTER TABLE servicos ADD COLUMN preco_texto VARCHAR(255) NULL AFTER preco');
        DB::statement('ALTER TABLE comandas ADD COLUMN preco_final_texto VARCHAR(255) NULL AFTER preco_final');
        DB::statement('ALTER TABLE comandas ADD COLUMN sinal_texto VARCHAR(255) NULL AFTER sinal');
        DB::statement('ALTER TABLE comanda_itens ADD COLUMN valor_texto VARCHAR(255) NULL AFTER valor');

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

        DB::statement('ALTER TABLE servicos DROP COLUMN preco');
        DB::statement('ALTER TABLE comandas DROP COLUMN preco_final');
        DB::statement('ALTER TABLE comandas DROP COLUMN sinal');
        DB::statement('ALTER TABLE comanda_itens DROP COLUMN valor');

        DB::statement('ALTER TABLE servicos CHANGE COLUMN preco_texto preco VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE comandas CHANGE COLUMN preco_final_texto preco_final VARCHAR(255) NOT NULL');
        DB::statement('ALTER TABLE comandas CHANGE COLUMN sinal_texto sinal VARCHAR(255) NULL');
        DB::statement('ALTER TABLE comanda_itens CHANGE COLUMN valor_texto valor VARCHAR(255) NOT NULL');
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
