<?php

namespace App\Http\Controllers;

use App\Models\Comanda;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoicePdf extends Controller
{
    public function generate(string $id)
    {

        $comanda = Comanda::findOrFail($id);
        $filename = 'comanda' . $id . 'cliente' . $comanda->cliente->nome . 'criado' . $comanda->created_at->format('dmY') . '.pdf';
        // Exemplo: buscar a comanda com ID 1
        $pdf = Pdf::loadView('pdf.invoice', compact('comanda'));
        return $pdf->stream($filename);
        // return $pdf->download('invoice.pdf') ;


    }
}
