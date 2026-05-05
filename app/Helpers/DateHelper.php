<?php

namespace App\Helpers;

use Carbon\Carbon;

class DateHelper
{
    public static function traduzirDiaSemana($data)
    {
        $diasSemana = [
            'Sunday' => 'domingo',
            'Monday' => 'segunda-feira',
            'Tuesday' => 'terça-feira',
            'Wednesday' => 'quarta-feira',
            'Thursday' => 'quinta-feira',
            'Friday' => 'sexta-feira',
            'Saturday' => 'sábado',
        ];

        $data = Carbon::parse($data);
        $dia = $data->format('l');

        return $diasSemana[$dia] ?? $dia;
    }
}
