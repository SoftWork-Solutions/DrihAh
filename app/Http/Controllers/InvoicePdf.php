<?php

namespace App\Http\Controllers;

use App\Models\Comanda;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoicePdf extends Controller
{
    public function generate(string $id)
    {

        $comanda = Comanda::with(['cliente', 'servico', 'itens'])->findOrFail($id);
        $itensPdf = $comanda->itens->map(function ($item) {
            $quantidade = max(1, (int) ($item->quantidade ?? 1));
            $valorUnitario = $this->normalizarValorMonetario((string) $item->valor);
            $subtotal = $valorUnitario * $quantidade;

            return [
                'nome' => $item->nome_servico,
                'quantidade' => $quantidade,
                'valor_unitario' => $this->formatarMoeda($valorUnitario),
                'valor_total' => $this->formatarMoeda($subtotal),
            ];
        });

        if ($itensPdf->isEmpty() && $comanda->servico) {
            $valorFallback = $this->normalizarValorMonetario((string) $comanda->preco_final);
            $itensPdf = collect([
                [
                    'nome' => $comanda->servico->nome,
                    'quantidade' => 1,
                    'valor_unitario' => $this->formatarMoeda($valorFallback),
                    'valor_total' => $this->formatarMoeda($valorFallback),
                ]
            ]);
        }

        $filename = 'comanda' . $id . 'cliente' . $comanda->cliente->nome . 'criado' . $comanda->created_at->format('dmY') . '.pdf';
        // Exemplo: buscar a comanda com ID 1
        $pdf = Pdf::loadView('pdf.invoice', compact('comanda', 'itensPdf'))
            ->setPaper('a4', 'landscape');
        return $pdf->stream($filename);
        // return $pdf->download('invoice.pdf') ;


    }

    private function normalizarValorMonetario(?string $valor): float
    {
        $limpo = preg_replace('/[^\d,.-]/', '', (string) $valor);

        if ($limpo === '' || $limpo === null) {
            return 0.0;
        }

        if (str_contains($limpo, ',') && str_contains($limpo, '.')) {
            if (strrpos($limpo, ',') > strrpos($limpo, '.')) {
                $limpo = str_replace('.', '', $limpo);
                $limpo = str_replace(',', '.', $limpo);
            } else {
                $limpo = str_replace(',', '', $limpo);
            }
        } elseif (str_contains($limpo, ',')) {
            $limpo = str_replace('.', '', $limpo);
            $limpo = str_replace(',', '.', $limpo);
        }

        return (float) $limpo;
    }

    private function formatarMoeda(float $valor): string
    {
        return 'R$ ' . number_format($valor, 2, ',', '.');
    }
}
