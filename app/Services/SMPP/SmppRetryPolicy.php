<?php

declare(strict_types=1);

namespace App\Services\SMPP;

class SmppRetryPolicy
{
    /**
     * Número máximo de tentativas,
     * incluindo a tentativa inicial.
     */
    public static function maxTentativas(string $finalidade): int
    {
        return match (strtoupper($finalidade)) {
            'OTP' => 2,
            default => 5,
        };
    }

    /**
     * Intervalo mínimo entre tentativas,
     * expresso em segundos.
     */
    public static function intervaloSegundos(string $finalidade): int
    {
        return match (strtoupper($finalidade)) {
            'OTP' => 3,
            default => 30,
        };
    }

    /**
     * Prioridade de processamento.
     */
    public static function prioridade(string $finalidade): int
    {
        return match (strtoupper($finalidade)) {
            'OTP' => 100,
            default => 10,
        };
    }

    /**
     * Verificar se ainda existem tentativas disponíveis.
     */
    public static function podeTentar(
        string $finalidade,
        int $tentativasRealizadas
    ): bool {
        return $tentativasRealizadas <
            self::maxTentativas($finalidade);
    }
}