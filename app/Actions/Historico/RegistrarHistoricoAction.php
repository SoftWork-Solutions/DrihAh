<?php

namespace App\Actions\Historico;

use App\Jobs\ProcessarHistoricosPendentesJob;
use App\Models\Historico;
use App\Models\HistoricoPendente;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Throwable;

class RegistrarHistoricoAction
{
    /**
     * @param array<string, mixed> $data
     */
    public function execute(array $data): void
    {
        $payload = $this->normalizePayload($data);

        try {
            $this->persist($payload);
        } catch (Throwable $exception) {
            Log::error('Falha ao salvar historico, payload sera armazenado para retentativa.', [
                'erro' => $exception->getMessage(),
                'nome_tabela' => $payload['nome_tabela'],
                'tipo_acao' => $payload['tipo_acao'],
                'user_id' => $payload['user_id'],
            ]);

            $this->storePending($payload, $exception);

            ProcessarHistoricosPendentesJob::dispatch(100)->delay(now()->addMinutes(5));
        }
    }

    public function retryPending(int $limit = 50): int
    {
        $processed = 0;

        /** @var Collection<int, HistoricoPendente> $pendentes */
        $pendentes = HistoricoPendente::query()
            ->where(function ($query): void {
                $query->whereNull('proxima_tentativa_em')
                    ->orWhere('proxima_tentativa_em', '<=', now());
            })
            ->orderBy('id')
            ->limit($limit)
            ->get();

        foreach ($pendentes as $pendente) {
            /** @var HistoricoPendente $pendente */
            try {
                /** @var array<string, mixed> $payload */
                $payload = is_array($pendente->payload) ? $pendente->payload : [];

                $this->persist($payload);

                $pendente->delete();
                $processed++;
            } catch (Throwable $exception) {
                $tentativas = ((int) $pendente->tentativas) + 1;
                $delayMinutes = min(60, max(1, $tentativas) * 5);

                $pendente->tentativas = $tentativas;
                $pendente->erro = mb_substr($exception->getMessage(), 0, 1000);
                $pendente->proxima_tentativa_em = Carbon::now()->addMinutes($delayMinutes);
                $pendente->save();

                Log::warning('Falha ao reprocessar historico pendente.', [
                    'historico_pendente_id' => $pendente->id,
                    'tentativas' => $tentativas,
                    'proxima_tentativa_em' => (string) $pendente->proxima_tentativa_em,
                ]);
            }
        }

        return $processed;
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function persist(array $payload): void
    {
        Historico::create([
            'nome_tabela' => $payload['nome_tabela'],
            'data_acao' => $payload['data_acao'],
            'tipo_acao' => $payload['tipo_acao'],
            'descricao' => $payload['descricao'],
            'user_id' => $payload['user_id'],
            'user_nome' => $payload['user_nome'],
            'registro' => $payload['registro'] !== null
                ? json_encode($payload['registro'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                : null,
            'anterior' => $payload['anterior'] !== null
                ? json_encode($payload['anterior'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                : null,
            'justificativa' => $payload['justificativa'],
        ]);
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function normalizePayload(array $data): array
    {
        return [
            'nome_tabela' => (string) ($data['nome_tabela'] ?? 'desconhecido'),
            'data_acao' => $data['data_acao'] ?? now(),
            'tipo_acao' => in_array($data['tipo_acao'] ?? null, ['create', 'update', 'delete'], true)
                ? $data['tipo_acao']
                : 'update',
            'descricao' => mb_substr((string) ($data['descricao'] ?? 'Acao sem descricao'), 0, 100),
            'user_id' => (int) ($data['user_id'] ?? 0),
            'user_nome' => mb_substr((string) ($data['user_nome'] ?? 'Sistema'), 0, 255),
            'registro' => $data['registro'] ?? null,
            'anterior' => $data['anterior'] ?? null,
            'justificativa' => isset($data['justificativa']) && $data['justificativa'] !== null
                ? (string) $data['justificativa']
                : null,
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function storePending(array $payload, Throwable $exception): void
    {
        try {
            HistoricoPendente::create([
                'payload' => $payload,
                'erro' => mb_substr($exception->getMessage(), 0, 1000),
                'tentativas' => 0,
                'proxima_tentativa_em' => Carbon::now()->addMinutes(5),
            ]);
        } catch (Throwable $pendingException) {
            Log::critical('Falha critica ao salvar historico pendente.', [
                'erro' => $pendingException->getMessage(),
                'payload' => $payload,
            ]);
        }
    }
}
