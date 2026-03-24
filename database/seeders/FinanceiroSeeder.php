<?php

namespace Database\Seeders;

use App\Models\Pagamento;
use App\Models\Recebimento;
use App\Models\SaidaRecorrente;
use App\Models\RecebimentoRecorrente;
use App\Models\CaixaPagamento;
use Illuminate\Database\Seeder;

class FinanceiroSeeder extends Seeder
{
    /**
     * Seed the financial data in the database.
     */
    public function run(): void
    {
        // Create sample one-time payments (outgoing)
        Pagamento::factory(25)->create();

        // Create sample one-time receivables (incoming)
        Recebimento::factory(30)->create();

        // Create sample recurring payments (outgoing)
        SaidaRecorrente::factory(12)->create();

        // Create sample recurring receivables (incoming)
        RecebimentoRecorrente::factory(15)->create();

        // Create sample cash register payments
        CaixaPagamento::factory(40)->create();
    }
}
