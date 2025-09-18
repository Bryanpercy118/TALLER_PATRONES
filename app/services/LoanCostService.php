<?php

namespace App\Services;

use App\Models\Tariff;

class LoanCostService
{
    /**
     * Estimar costo sencillo basado en tarifa por minuto
     */
    public static function estimate(string $transportType, int $minutes): array
    {
        // Buscar la tarifa activa para el tipo de transporte
        $tariff = Tariff::where('transport_type', $transportType)
                        ->where('active', true)
                        ->first();

        if (!$tariff) {
            return [
                'cost'    => 0,
                'minutes' => $minutes,
                'rate'    => 0,
            ];
        }

        $cost = $tariff->per_min * $minutes;

        return [
            'cost'    => $cost,
            'minutes' => $minutes,
            'rate'    => $tariff->per_min,
        ];
    }
}
