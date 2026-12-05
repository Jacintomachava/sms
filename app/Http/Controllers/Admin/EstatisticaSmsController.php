<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conta;
use App\Models\SenderId;
use App\Services\Estatisticas\EstatisticaSmsService;
use Illuminate\Http\Request;

class EstatisticaSmsController extends Controller
{
    public function index(Request $request, EstatisticaSmsService $service) {

        /*
        |--------------------------------------------------------------------------
        | VALIDAR FILTROS
        |--------------------------------------------------------------------------
        */
        $request->validate([
            'periodo' => 'nullable|in:hoje,7dias,30dias,3meses,6meses,12meses',
            'conta_id' => 'nullable|integer|exists:contas,id',
            'sender_id' => 'nullable|integer|exists:sender_ids,id',
            'operadora' => 'nullable|in:VODACOM,MOVITEL,TMCEL,OUTROS',
        ]);

        $periodo = $request->input('periodo', '12meses');

        $filtros = [
            'conta_id' => $request->input('conta_id'),
            'sender_id' => $request->input('sender_id'),
            'operadora' => $request->input('operadora'),
        ];

        /*
        |--------------------------------------------------------------------------
        | DEFINIR PERÍODO
        |--------------------------------------------------------------------------
        */
        $fim = now();

        $inicio = match ($periodo) {

            'hoje' => now()->startOfDay(),

            '7dias' => now()
                ->subDays(6)
                ->startOfDay(),

            '30dias' => now()
                ->subDays(29)
                ->startOfDay(),

            '3meses' => now()
                ->startOfMonth()
                ->subMonths(2),

            '6meses' => now()
                ->startOfMonth()
                ->subMonths(5),

            default => now()
                ->startOfMonth()
                ->subMonths(11),
        };

        /*
        |--------------------------------------------------------------------------
        | INDICADORES
        |--------------------------------------------------------------------------
        */
        $global = $service->indicadoresGlobais(
            $filtros
        );

        $indicadores = $service->indicadoresPeriodo(
            $inicio,
            $fim,
            $filtros
        );

        /*
        |--------------------------------------------------------------------------
        | GRÁFICOS
        |--------------------------------------------------------------------------
        */
        $historicoMensal = $service->historicoMensal(
            $inicio,
            $fim,
            $filtros
        );

        $inicioDiario = now()
            ->subDays(29)
            ->startOfDay();

        if ($inicio->gt($inicioDiario)) {
            $inicioDiario = $inicio->copy();
        }

        $historicoDiario = $service->historicoDiario(
            $inicioDiario,
            $fim,
            $filtros
        );

        /*
        |--------------------------------------------------------------------------
        | OPERADORAS
        |--------------------------------------------------------------------------
        */
        $operadoras = $service->porOperadora(
            $inicio,
            $fim,
            $filtros
        );

        /*
        |--------------------------------------------------------------------------
        | RANKING DE CONTAS
        |--------------------------------------------------------------------------
        */
        $rankingContas = $service->porConta(
            $inicio,
            $fim,
            $filtros
        );

        /*
        |--------------------------------------------------------------------------
        | PROJECÇÃO MENSAL
        |--------------------------------------------------------------------------
        */
        $projecao = $service->projecaoMensal(
            $filtros
        );

        /*
        |--------------------------------------------------------------------------
        | DADOS DOS FILTROS
        |--------------------------------------------------------------------------
        */
        $contas = Conta::query()
            ->select('id', 'nome')
            ->orderBy('nome')
            ->get();

        $senders = SenderId::query()
            ->select('id', 'sender')
            ->orderBy('sender')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | VIEW
        |--------------------------------------------------------------------------
        */
        return view('admin.estatisticas.index', compact(
            'global',
            'indicadores',
            'historicoMensal',
            'historicoDiario',
            'operadoras',
            'rankingContas',
            'projecao',
            'contas',
            'senders',
            'periodo',
            'filtros',
            'inicio',
            'fim'
        ));
    }
}