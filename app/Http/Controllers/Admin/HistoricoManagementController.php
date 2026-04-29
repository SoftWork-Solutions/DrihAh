<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Historico;
use Illuminate\Http\Request;

class HistoricoManagementController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $tipoAcao = trim((string) $request->query('tipo_acao', ''));
        $nomeTabela = trim((string) $request->query('nome_tabela', ''));
        $userId = $request->query('user_id');

        $historicos = Historico::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($nested) use ($search): void {
                    $nested->where('descricao', 'like', '%' . $search . '%')
                        ->orWhere('user_nome', 'like', '%' . $search . '%')
                        ->orWhere('nome_tabela', 'like', '%' . $search . '%')
                        ->orWhere('justificativa', 'like', '%' . $search . '%');
                });
            })
            ->when($tipoAcao !== '', function ($query) use ($tipoAcao): void {
                $query->where('tipo_acao', $tipoAcao);
            })
            ->when($nomeTabela !== '', function ($query) use ($nomeTabela): void {
                $query->where('nome_tabela', $nomeTabela);
            })
            ->when(is_numeric($userId), function ($query) use ($userId): void {
                $query->where('user_id', (int) $userId);
            })
            ->orderByDesc('data_acao')
            ->paginate(20)
            ->withQueryString();

        $tiposAcao = ['create', 'update', 'delete'];
        $tabelas = Historico::query()->select('nome_tabela')->distinct()->orderBy('nome_tabela')->pluck('nome_tabela');

        return view('admin.historicos.index', compact('historicos', 'search', 'tipoAcao', 'nomeTabela', 'userId', 'tiposAcao', 'tabelas'));
    }
}
