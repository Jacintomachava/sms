<?php

declare(strict_types=1);

namespace App\Services\SMPP;

use Illuminate\Support\Facades\DB;

class SmppOutboxService
{
    public static function finalizar(int $smsId): void
    {
        DB::table('sms_outbox')
            ->where('sms_id', $smsId)
            ->whereIn('estado', [
                'PENDENTE',
                'PUBLICADO',
            ])
            ->update([
                'estado' => 'PROCESSADO',
                'processado_em' => now(),
                'updated_at' => now(),
            ]);
    }
}