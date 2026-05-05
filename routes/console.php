<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Actions\Historico\RegistrarHistoricoAction;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('historicos:reprocessar-pendentes {--limit=100}', function (RegistrarHistoricoAction $registrarHistorico): void {
    $limit = max(1, (int) $this->option('limit'));
    $processados = $registrarHistorico->retryPending($limit);

    $this->info("Historicos pendentes processados: {$processados}");
})->purpose('Reprocessa registros de historico que falharam anteriormente');

Schedule::command('historicos:reprocessar-pendentes --limit=100')
    ->everyFiveMinutes()
    ->withoutOverlapping();
