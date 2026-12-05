<?php

namespace App\Services\Estatisticas;

use App\Models\Sms;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class EstatisticaSmsService
{
    /*
    |--------------------------------------------------------------------------
    | REGRA DE ACEITAÇÃO PELA OPERADORA
    |--------------------------------------------------------------------------
    */

    private const ACEITE = "
        estado IN ('ENVIADO', 'ENTREGUE', 'FALHADO')
        AND provider_message_id IS NOT NULL
        AND provider_message_id <> ''
        AND enviado_em IS NOT NULL
    ";

    /*
    |--------------------------------------------------------------------------
    | IDENTIFICAÇÃO DA OPERADORA
    |--------------------------------------------------------------------------
    */

    private const OPERADORA = "
        CASE
            WHEN LEFT(telefone, 2) IN ('84', '85')
                THEN 'VODACOM'

            WHEN LEFT(telefone, 2) IN ('86', '87')
                THEN 'MOVITEL'

            WHEN LEFT(telefone, 2) IN ('82', '83')
                THEN 'TMCEL'

            ELSE 'OUTROS'
        END
    ";

    /*
    |--------------------------------------------------------------------------
    | QUERY BASE
    |--------------------------------------------------------------------------
    */

    private function queryBase(array $filtros = []): Builder
    {
        $query = Sms::query();

        if (!empty($filtros['conta_id'])) {
            $query->where('conta_id', $filtros['conta_id']);
        }

        if (!empty($filtros['sender_id'])) {
            $query->where('sender_id', $filtros['sender_id']);
        }

        if (!empty($filtros['operadora'])) {
            $query->whereRaw(
                '(' . self::OPERADORA . ') = ?',
                [$filtros['operadora']]
            );
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | CAMPOS ESTATÍSTICOS
    |--------------------------------------------------------------------------
    */

    private function camposEstatisticos(): string
    {
        $aceite = self::ACEITE;

        return "
            COUNT(*) as total,

            COALESCE(SUM(
                CASE WHEN {$aceite}
                THEN 1 ELSE 0 END
            ), 0) as aceites,

            COALESCE(SUM(estado = 'ENTREGUE'), 0)
                as entregues,

            COALESCE(SUM(estado = 'FALHADO'), 0)
                as falhadas,

            COALESCE(SUM(estado = 'INCERTO'), 0)
                as incertas,

            COALESCE(SUM(estado = 'REJEITADO'), 0)
                as rejeitadas,

            COALESCE(SUM(estado = 'PENDENTE'), 0)
                as pendentes,

            COALESCE(SUM(estado = 'PROCESSANDO'), 0)
                as processando,

            COALESCE(SUM(estado = 'ENVIADO'), 0)
                as enviadas,

            COALESCE(SUM(
                CASE WHEN {$aceite}
                THEN segmentos ELSE 0 END
            ), 0) as segmentos_aceites,

            ROUND(
                AVG(
                    CASE
                        WHEN estado = 'ENTREGUE'
                        AND enviado_em IS NOT NULL
                        AND entregue_em >= enviado_em
                        THEN TIMESTAMPDIFF(
                            SECOND,
                            enviado_em,
                            entregue_em
                        )
                        ELSE NULL
                    END
                ), 2
            ) as tempo_medio_entrega
        ";
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALIZAR RESULTADOS E CALCULAR TAXAS
    |--------------------------------------------------------------------------
    */

    private function normalizar($dados): array
    {
        $total = (int) ($dados->total ?? 0);
        $aceites = (int) ($dados->aceites ?? 0);
        $entregues = (int) ($dados->entregues ?? 0);

        return [
            'total' => $total,
            'aceites' => $aceites,
            'entregues' => $entregues,
            'falhadas' => (int) ($dados->falhadas ?? 0),
            'incertas' => (int) ($dados->incertas ?? 0),
            'rejeitadas' => (int) ($dados->rejeitadas ?? 0),
            'pendentes' => (int) ($dados->pendentes ?? 0),
            'processando' => (int) ($dados->processando ?? 0),
            'enviadas' => (int) ($dados->enviadas ?? 0),

            'segmentos_aceites' =>
                (int) ($dados->segmentos_aceites ?? 0),

            'taxa_envio' => $total > 0
                ? round(($aceites / $total) * 100, 2)
                : null,

            'taxa_entrega' => $total > 0
                ? round(($entregues / $total) * 100, 2)
                : null,

            'taxa_entrega_aceites' => $aceites > 0
                ? round(($entregues / $aceites) * 100, 2)
                : null,

            'tempo_medio_entrega' =>
                isset($dados->tempo_medio_entrega)
                    ? (float) $dados->tempo_medio_entrega
                    : null,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | INDICADORES GLOBAIS
    |--------------------------------------------------------------------------
    */

    public function indicadoresGlobais(
        array $filtros = []
    ): array {
        $dados = $this->queryBase($filtros)
            ->selectRaw($this->camposEstatisticos())
            ->first();

        return $this->normalizar($dados);
    }

    /*
    |--------------------------------------------------------------------------
    | INDICADORES POR PERÍODO
    |--------------------------------------------------------------------------
    */

    public function indicadoresPeriodo(
        Carbon $inicio,
        Carbon $fim,
        array $filtros = []
    ): array {
        $dados = $this->queryBase($filtros)
            ->whereBetween('created_at', [$inicio, $fim])
            ->selectRaw($this->camposEstatisticos())
            ->first();

        return $this->normalizar($dados);
    }

    /*
    |--------------------------------------------------------------------------
    | HISTÓRICO MENSAL
    |--------------------------------------------------------------------------
    */

    public function historicoMensal(
        Carbon $inicio,
        Carbon $fim,
        array $filtros = []
    ): array {
        $dados = $this->queryBase($filtros)
            ->whereBetween('created_at', [$inicio, $fim])
            ->selectRaw("
                DATE_FORMAT(created_at, '%Y-%m') as mes
            ")
            ->selectRaw($this->camposEstatisticos())
            ->groupByRaw("DATE_FORMAT(created_at, '%Y-%m')")
            ->orderBy('mes')
            ->get()
            ->keyBy('mes');

        $resultado = [];

        $data = $inicio->copy()->startOfMonth();

        $ultimoMes = $fim->copy()->startOfMonth();

        while ($data->lte($ultimoMes)) {

            $chave = $data->format('Y-m');

            $registo = $dados->get($chave);

            $resultado[] = array_merge(
                [
                    'mes' => $chave,

                    'label' => ucfirst(
                        $data->copy()
                            ->locale('pt')
                            ->translatedFormat('M Y')
                    ),
                ],
                $this->normalizar($registo)
            );

            $data->addMonth();
        }

        return $resultado;
    }

    /*
    |--------------------------------------------------------------------------
    | HISTÓRICO DIÁRIO
    |--------------------------------------------------------------------------
    */

    public function historicoDiario(
        Carbon $inicio,
        Carbon $fim,
        array $filtros = []
    ): array {
        $dados = $this->queryBase($filtros)
            ->whereBetween('created_at', [$inicio, $fim])
            ->selectRaw('DATE(created_at) as dia')
            ->selectRaw($this->camposEstatisticos())
            ->groupByRaw('DATE(created_at)')
            ->orderBy('dia')
            ->get()
            ->keyBy('dia');

        $resultado = [];

        $data = $inicio->copy()->startOfDay();

        while ($data->lte($fim)) {

            $chave = $data->format('Y-m-d');

            $resultado[] = array_merge(
                [
                    'dia' => $chave,
                    'label' => $data->format('d/m'),
                ],
                $this->normalizar($dados->get($chave))
            );

            $data->addDay();
        }

        return $resultado;
    }

    /*
    |--------------------------------------------------------------------------
    | DESEMPENHO POR OPERADORA
    |--------------------------------------------------------------------------
    */

    public function porOperadora(
        Carbon $inicio,
        Carbon $fim,
        array $filtros = []
    ): array {
        return $this->queryBase($filtros)
            ->whereBetween('created_at', [$inicio, $fim])
            ->selectRaw(self::OPERADORA . ' as operadora')
            ->selectRaw($this->camposEstatisticos())
            ->groupBy('operadora')
            ->orderByDesc('total')
            ->get()
            ->map(function ($item) {

                return array_merge(
                    ['operadora' => $item->operadora],
                    $this->normalizar($item)
                );

            })
            ->toArray();
    }

    /*
    |--------------------------------------------------------------------------
    | RANKING DE CLIENTES
    |--------------------------------------------------------------------------
    */

    public function porConta(
        Carbon $inicio,
        Carbon $fim,
        array $filtros = []
    ): array {
        return $this->queryBase($filtros)
            ->whereBetween('created_at', [$inicio, $fim])
            ->select('conta_id')
            ->selectRaw($this->camposEstatisticos())
            ->groupBy('conta_id')
            ->orderByDesc('aceites')
            ->limit(10)
            ->get()
            ->map(function ($item) {

                return array_merge(
                    ['conta_id' => $item->conta_id],
                    $this->normalizar($item)
                );

            })
            ->toArray();
    }

    /*
    |--------------------------------------------------------------------------
    | PROJECÇÃO DE CRESCIMENTO MENSAL
    |--------------------------------------------------------------------------
    */

    public function projecaoMensal(
        array $filtros = []
    ): array {
        $agora = now();

        $inicioMes = $agora->copy()->startOfMonth();

        $inicioMesAnterior = $inicioMes
            ->copy()
            ->subMonth();

        $fimMesAnterior = $inicioMesAnterior
            ->copy()
            ->endOfMonth();

        $actual = $this->indicadoresPeriodo(
            $inicioMes,
            $agora,
            $filtros
        );

        $anterior = $this->indicadoresPeriodo(
            $inicioMesAnterior,
            $fimMesAnterior,
            $filtros
        );

        $diasDecorridos = max(1, $agora->day);

        $diasMes = $agora->daysInMonth;

        $mediaDiaria = $actual['total'] / $diasDecorridos;

        $mediaAceites = $actual['aceites'] / $diasDecorridos;

        $projecaoTotal = (int) round(
            $mediaDiaria * $diasMes
        );

        $projecaoAceites = (int) round(
            $mediaAceites * $diasMes
        );

        $crescimentoActual = $anterior['total'] > 0
            ? round(
                (
                    ($actual['total'] - $anterior['total'])
                    / $anterior['total']
                ) * 100,
                2
            )
            : null;

        $crescimentoProjectado = $anterior['total'] > 0
            ? round(
                (
                    ($projecaoTotal - $anterior['total'])
                    / $anterior['total']
                ) * 100,
                2
            )
            : null;

        return [
            'mes_actual' => ucfirst(
                $agora->copy()
                    ->locale('pt')
                    ->translatedFormat('F Y')
            ),

            'mes_anterior' => ucfirst(
                $inicioMesAnterior->copy()
                    ->locale('pt')
                    ->translatedFormat('F Y')
            ),

            'dias_decorridos' => $diasDecorridos,
            'dias_mes' => $diasMes,

            'dias_restantes' =>
                $diasMes - $diasDecorridos,

            'total_actual' => $actual['total'],

            'aceites_actual' => $actual['aceites'],

            'total_mes_anterior' => $anterior['total'],

            'media_diaria' => round($mediaDiaria, 2),

            'media_diaria_aceites' => round(
                $mediaAceites,
                2
            ),

            'projecao_total' => $projecaoTotal,

            'projecao_aceites' => $projecaoAceites,

            'crescimento_actual' => $crescimentoActual,

            'crescimento_projectado' =>
                $crescimentoProjectado,

            'percentagem_mes' => round(
                ($diasDecorridos / $diasMes) * 100,
                2
            ),
        ];
    }
}