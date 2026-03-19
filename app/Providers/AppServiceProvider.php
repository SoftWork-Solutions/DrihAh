<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        if (!function_exists('traduzirDia')) {
            function traduzirDia($data) {
                $diasSemana = [
                    'Sunday' => 'domingo',
                    'Monday' => 'segunda-feira',
                    'Tuesday' => 'terça-feira',
                    'Wednesday' => 'quarta-feira',
                    'Thursday' => 'quinta-feira',
                    'Friday' => 'sexta-feira',
                    'Saturday' => 'sábado',
                ];

                $data = \Carbon\Carbon::parse($data);
                $dia = $data->format('l');

                return $diasSemana[$dia] ?? $dia;
            }
        }
    }
}
