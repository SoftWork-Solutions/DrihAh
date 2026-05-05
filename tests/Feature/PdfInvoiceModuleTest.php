<?php

namespace Tests\Feature;

use App\Models\Comanda;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PdfInvoiceModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_with_ver_os_permission_can_generate_pdf_invoice(): void
    {
        $this->seed(PermissionSeeder::class);

        $atendente = User::factory()->create();
        $atendente->syncRoles(['atendente']);

        $comanda = Comanda::factory()->create();

        $response = $this->actingAs($atendente)
            ->get(route('invoices.generate', $comanda->id));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_user_without_ver_os_permission_gets_403_on_pdf_invoice(): void
    {
        $this->seed(PermissionSeeder::class);

        $financeiro = User::factory()->create();
        $financeiro->syncRoles(['financeiro']);

        $comanda = Comanda::factory()->create();

        $this->actingAs($financeiro)
            ->get(route('invoices.generate', $comanda->id))
            ->assertForbidden();
    }
}
