@extends('layouts.app')

@section('conteudo')

<style>
    .estatisticas-sms {
        --sms-primary: #2563eb;
        --sms-success: #16a34a;
        --sms-danger: #dc2626;
        --sms-warning: #d97706;
        --sms-muted: #64748b;
    }

    .estatisticas-sms .stat-card {
        background: #fff;
        border: 1px solid #e9edf2;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 3px 12px rgba(0,0,0,.035);
    }

    .estatisticas-sms .stat-label {
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
        margin-bottom: 10px;
    }

    .estatisticas-sms .stat-value {
        font-size: 29px;
        font-weight: 700;
        line-height: 1.2;
        color: #1e293b;
    }

    .estatisticas-sms .stat-description {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 8px;
    }

    .estatisticas-sms .section-title {
        font-size: 17px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .estatisticas-sms .section-description {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 20px;
    }

    .estatisticas-sms .chart-card {
        background: #fff;
        border: 1px solid #e9edf2;
        border-radius: 12px;
        padding: 22px;
        height: 100%;
    }

    .estatisticas-sms .projection-card {
        background: linear-gradient(
            120deg,
            #0f172a,
            #1e3a8a
        );
        color: white;
        border-radius: 14px;
        padding: 26px;
    }

    .estatisticas-sms .projection-label {
        color: #bfdbfe;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .estatisticas-sms .projection-value {
        font-size: 30px;
        font-weight: 700;
    }

    .estatisticas-sms .projection-item {
        background: rgba(255,255,255,.08);
        padding: 18px;
        border-radius: 10px;
        height: 100%;
    }

    .estatisticas-sms .progress {
        height: 9px;
        border-radius: 20px;
        background: #e2e8f0;
    }

    .estatisticas-sms .table th {
        background: #f8fafc;
        font-size: 12px;
        color: #475569;
        white-space: nowrap;
        padding: 13px;
    }

    .estatisticas-sms .table td {
        font-size: 13px;
        padding: 13px;
        vertical-align: middle;
        white-space: nowrap;
    }

    .estatisticas-sms .network-name {
        font-size: 15px;
        font-weight: 700;
    }

    .estatisticas-sms .network-vodacom {
        color: #e60000;
    }

    .estatisticas-sms .network-movitel {
        color: #f97316;
    }

    .estatisticas-sms .network-tmcel {
        color: #2563eb;
    }

    .estatisticas-sms .filter-label {
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 6px;
    }

    .estatisticas-sms .text-stat-success {
        color: #16a34a !important;
    }

    .estatisticas-sms .text-stat-danger {
        color: #dc2626 !important;
    }

    .estatisticas-sms .text-stat-warning {
        color: #d97706 !important;
    }
</style>

@php

    $numero = fn($valor) =>
        number_format((float) $valor, 0, ',', '.');

    $decimal = fn($valor) =>
        number_format((float) $valor, 2, ',', '.');

    $percentagem = fn($valor) =>
        $valor === null
            ? '—'
            : number_format($valor, 2, ',', '.') . '%';

    $crescimento = fn($valor) =>
        $valor === null
            ? '—'
            : ($valor > 0 ? '+' : '')
                . number_format($valor, 2, ',', '.')
                . '%';

    $nomesContas = $contas->pluck('nome', 'id');

    $cards = [
        [
            'label' => 'Total de mensagens',
            'value' => $numero($indicadores['total']),
            'description' => 'Mensagens registadas',
            'class' => '',
        ],
        [
            'label' => 'SMS aceites',
            'value' => $numero($indicadores['aceites']),
            'description' => 'Aceites pela operadora',
            'class' => 'text-primary',
        ],
        [
            'label' => 'SMS entregues',
            'value' => $numero($indicadores['entregues']),
            'description' => 'Entrega confirmada',
            'class' => 'text-stat-success',
        ],
        [
            'label' => 'SMS falhadas',
            'value' => $numero($indicadores['falhadas']),
            'description' => 'Falhas registadas',
            'class' => 'text-stat-danger',
        ],
        [
            'label' => 'Taxa de envio',
            'value' => $percentagem($indicadores['taxa_envio']),
            'description' => 'Aceites / Total',
            'class' => 'text-primary',
        ],
        [
            'label' => 'Taxa de entrega',
            'value' => $percentagem($indicadores['taxa_entrega']),
            'description' => 'Entregues / Total',
            'class' => 'text-stat-success',
        ],
        [
            'label' => 'Entrega após aceitação',
            'value' => $percentagem(
                $indicadores['taxa_entrega_aceites']
            ),
            'description' => 'Entregues / Aceites',
            'class' => 'text-stat-success',
        ],
        [
            'label' => 'SMS incertas',
            'value' => $numero($indicadores['incertas']),
            'description' => 'Submissão não confirmada',
            'class' => 'text-stat-warning',
        ],
        [
            'label' => 'SMS rejeitadas',
            'value' => $numero($indicadores['rejeitadas']),
            'description' => 'Mensagens rejeitadas',
            'class' => 'text-stat-danger',
        ],
        [
            'label' => 'Segmentos aceites',
            'value' => $numero(
                $indicadores['segmentos_aceites']
            ),
            'description' => 'Segmentos das mensagens aceites',
            'class' => '',
        ],
        [
            'label' => 'SMS pendentes',
            'value' => $numero(
                $indicadores['pendentes']
                + $indicadores['processando']
            ),
            'description' => 'Aguardam processamento',
            'class' => 'text-stat-warning',
        ],
        [
            'label' => 'Tempo médio de entrega',
            'value' => $indicadores['tempo_medio_entrega'] !== null
                ? $decimal($indicadores['tempo_medio_entrega']) . ' s'
                : '—',
            'description' => 'Submissão até entrega confirmada',
            'class' => '',
        ],
    ];

@endphp

<div class="container-fluid estatisticas-sms">

    {{-- CABEÇALHO --}}

    <div class="d-flex justify-content-between
                align-items-center flex-wrap mb-4">

        <div>
            <h3 class="mb-1">
                Estatísticas de SMS
            </h3>

            <p class="text-muted mb-0">
                Monitorização de desempenho e crescimento da InfoSMS
            </p>
        </div>

        <div class="mt-2">
            <a href="{{ request()->fullUrl() }}"
               class="btn btn-outline-primary">

                Actualizar dados

            </a>
        </div>

    </div>


    {{-- FILTROS --}}

    <div class="chart-card mb-4">

        <form method="GET"
              action="{{ route('admin.estatisticas.index') }}">

            <div class="row align-items-end">

                <div class="col-md-3 mb-3">

                    <label class="filter-label">
                        Período
                    </label>

                    <select name="periodo" class="form-control">

                        @foreach([
                            'hoje' => 'Hoje',
                            '7dias' => 'Últimos 7 dias',
                            '30dias' => 'Últimos 30 dias',
                            '3meses' => 'Últimos 3 meses',
                            '6meses' => 'Últimos 6 meses',
                            '12meses' => 'Últimos 12 meses'
                        ] as $key => $label)

                            <option value="{{ $key }}"
                                {{ $periodo === $key
                                    ? 'selected' : '' }}>

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-3 mb-3">

                    <label class="filter-label">
                        Cliente
                    </label>

                    <select name="conta_id" class="form-control">

                        <option value="">
                            Todas as contas
                        </option>

                        @foreach($contas as $conta)

                            <option value="{{ $conta->id }}"
                                {{ (string) request('conta_id')
                                    === (string) $conta->id
                                    ? 'selected' : '' }}>

                                {{ $conta->nome }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-2 mb-3">

                    <label class="filter-label">
                        Operadora
                    </label>

                    <select name="operadora" class="form-control">

                        <option value="">
                            Todas
                        </option>

                        @foreach([
                            'VODACOM',
                            'MOVITEL',
                            'TMCEL',
                            'OUTROS'
                        ] as $operadora)

                            <option value="{{ $operadora }}"
                                {{ request('operadora') === $operadora
                                    ? 'selected' : '' }}>

                                {{ $operadora }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-2 mb-3">

                    <label class="filter-label">
                        Sender ID
                    </label>

                    <select name="sender_id" class="form-control">

                        <option value="">
                            Todos
                        </option>

                        @foreach($senders as $sender)

                            <option value="{{ $sender->id }}"
                                {{ (string) request('sender_id')
                                    === (string) $sender->id
                                    ? 'selected' : '' }}>

                                {{ $sender->sender }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-2 mb-3">

                    <button type="submit"
                            class="btn btn-primary w-100">

                        Filtrar

                    </button>

                </div>

            </div>

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap">

                <small class="text-muted">

                    Período:
                    {{ $inicio->format('d/m/Y') }}
                    até
                    {{ $fim->format('d/m/Y') }}

                </small>

                <a href="{{ route('admin.estatisticas.index') }}"
                   class="text-muted">

                    Limpar filtros

                </a>

            </div>

        </form>

    </div>


    {{-- RESUMO GLOBAL --}}

    <div class="chart-card mb-4">

        <div class="section-title">
            Resumo histórico
        </div>

        <div class="section-description">
            Desde o início da plataforma, respeitando
            os filtros de cliente, operadora e Sender ID.
        </div>

        <div class="row">

            @foreach([
                'Total de mensagens' => $numero($global['total']),
                'Total aceite' => $numero($global['aceites']),
                'Total entregue' => $numero($global['entregues']),
                'Taxa de envio' => $percentagem($global['taxa_envio']),
                'Taxa de entrega' => $percentagem($global['taxa_entrega']),
                'Segmentos aceites' => $numero($global['segmentos_aceites'])
            ] as $label => $valor)

                <div class="col-xl-2 col-md-4 col-6 mb-3">

                    <div class="stat-label">
                        {{ $label }}
                    </div>

                    <div class="stat-value">
                        {{ $valor }}
                    </div>

                </div>

            @endforeach

        </div>

    </div>


    {{-- INDICADORES DO PERÍODO --}}

    <h5 class="mb-3">
        Indicadores do período seleccionado
    </h5>

    <div class="row mb-3">

        @foreach($cards as $card)

            <div class="col-xl-3 col-md-4 col-sm-6 mb-3">

                <div class="stat-card">

                    <div class="stat-label">
                        {{ $card['label'] }}
                    </div>

                    <div class="stat-value {{ $card['class'] }}">
                        {{ $card['value'] }}
                    </div>

                    <div class="stat-description">
                        {{ $card['description'] }}
                    </div>

                </div>

            </div>

        @endforeach

    </div>


    {{-- PROJECÇÃO MENSAL --}}

    <div class="projection-card mb-4">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap mb-4">

            <div>

                <h5 class="text-white mb-1">
                    Projecção de crescimento mensal
                </h5>

                <small style="color:#bfdbfe">

                    {{ $projecao['mes_actual'] }}
                    · Estimativa baseada na média diária

                </small>

            </div>

            <div class="mt-2">

                Dia {{ $projecao['dias_decorridos'] }}
                de {{ $projecao['dias_mes'] }}

            </div>

        </div>

        <div class="row">

            @foreach([
                'Volume do mês anterior' =>
                    $numero($projecao['total_mes_anterior']),

                'Volume actual' =>
                    $numero($projecao['total_actual']),

                'Média diária' =>
                    $decimal($projecao['media_diaria']),

                'Projecção de mensagens' =>
                    $numero($projecao['projecao_total']),

                'Projecção de SMS aceites' =>
                    $numero($projecao['projecao_aceites']),

                'Crescimento projectado' =>
                    $crescimento(
                        $projecao['crescimento_projectado']
                    )
            ] as $label => $valor)

                <div class="col-xl-4 col-md-6 mb-3">

                    <div class="projection-item">

                        <div class="projection-label">
                            {{ $label }}
                        </div>

                        <div class="projection-value">
                            {{ $valor }}
                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        <div class="d-flex justify-content-between mb-2">

            <small>Progresso do calendário mensal</small>

            <small>
                {{ $percentagem($projecao['percentagem_mes']) }}
            </small>

        </div>

        <div class="progress"
             style="background:rgba(255,255,255,.15)">

            <div class="progress-bar"
                 style="background:#60a5fa;
                        width:{{ $projecao['percentagem_mes'] }}%">

            </div>

        </div>

        <div class="mt-3" style="color:#bfdbfe;font-size:12px">

            Crescimento actual em relação ao mês anterior:

            <strong>
                {{ $crescimento($projecao['crescimento_actual']) }}
            </strong>

            · {{ $projecao['dias_restantes'] }} dias restantes.

        </div>

        <div class="mt-2" style="color:#bfdbfe;font-size:12px">

            A projecção considera sempre o mês corrente,
            independentemente do período seleccionado.
            É uma estimativa, não uma previsão garantida.

        </div>

    </div>


    {{-- GRÁFICOS PRINCIPAIS --}}

    <div class="row">

        <div class="col-xl-8 mb-4">

            <div class="chart-card">

                <div class="section-title">
                    Evolução mensal de SMS
                </div>

                <div class="section-description">
                    Volume de mensagens por mês
                </div>

                <div id="graficoMensal"></div>

            </div>

        </div>

        <div class="col-xl-4 mb-4">

            <div class="chart-card">

                <div class="section-title">
                    Distribuição por estado
                </div>

                <div class="section-description">
                    Situação actual das mensagens
                </div>

                <div id="graficoEstados"></div>

            </div>

        </div>

        <div class="col-xl-8 mb-4">

            <div class="chart-card">

                <div class="section-title">
                    Evolução da qualidade do serviço
                </div>

                <div class="section-description">
                    Taxa de envio e entrega por mês
                </div>

                <div id="graficoTaxas"></div>

            </div>

        </div>

        <div class="col-xl-4 mb-4">

            <div class="chart-card">

                <div class="section-title">
                    Crescimento mensal
                </div>

                <div class="section-description">
                    Realizado e projectado
                </div>

                <div id="graficoProjecao"></div>

            </div>

        </div>

        <div class="col-12 mb-4">

            <div class="chart-card">

                <div class="section-title">
                    Actividade diária
                </div>

                <div class="section-description">
                    Até aos últimos 30 dias do período
                </div>

                <div id="graficoDiario"></div>

            </div>

        </div>

    </div>


    {{-- OPERADORAS --}}

    <div class="chart-card mb-4">

        <div class="section-title">
            Desempenho por operadora
        </div>

        <div class="section-description">
            Redes identificadas pelo prefixo telefónico
        </div>

        <div class="row">

            @forelse($operadoras as $op)

                @php

                    $taxa = $op['taxa_entrega_aceites'];

                    $cor = $taxa === null
                        ? '#94a3b8'
                        : ($taxa >= 95
                            ? '#16a34a'
                            : ($taxa >= 80
                                ? '#d97706'
                                : '#dc2626'));

                @endphp

                <div class="col-xl-4 col-md-6 mb-3">

                    <div class="stat-card">

                        <div class="d-flex
                                    justify-content-between
                                    align-items-center mb-3">

                            <span class="network-name
                                network-{{ strtolower($op['operadora']) }}">

                                {{ $op['operadora'] }}

                            </span>

                            <strong style="color:{{ $cor }}">

                                {{ $percentagem($taxa) }}

                            </strong>

                        </div>

                        <div class="progress mb-2">

                            <div class="progress-bar"
                                 style="background:{{ $cor }};
                                 width:{{ $taxa ?? 0 }}%">

                            </div>

                        </div>

                        <small class="text-muted">
                            Entrega após aceitação
                        </small>

                        <hr>

                        <div class="row">

                            @foreach([
                                'Total' => 'total',
                                'Aceites' => 'aceites',
                                'Entregues' => 'entregues',
                                'Falhadas' => 'falhadas',
                                'Incertas' => 'incertas',
                                'Rejeitadas' => 'rejeitadas'
                            ] as $label => $campo)

                                <div class="col-4 mb-3">

                                    <small class="text-muted">
                                        {{ $label }}
                                    </small>

                                    <div class="font-weight-bold">
                                        {{ $numero($op[$campo]) }}
                                    </div>

                                </div>

                            @endforeach

                        </div>

                        <hr>

                        <div class="d-flex
                                    justify-content-between mb-2">

                            <small>Taxa de envio</small>

                            <strong>
                                {{ $percentagem($op['taxa_envio']) }}
                            </strong>

                        </div>

                        <div class="d-flex
                                    justify-content-between mb-2">

                            <small>Entrega global</small>

                            <strong>
                                {{ $percentagem($op['taxa_entrega']) }}
                            </strong>

                        </div>

                        <div class="d-flex
                                    justify-content-between">

                            <small>Tempo médio de entrega</small>

                            <strong>

                                {{ $op['tempo_medio_entrega'] !== null
                                    ? $decimal(
                                        $op['tempo_medio_entrega']
                                      ) . ' s'
                                    : '—' }}

                            </strong>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-muted py-4 text-center">
                    Sem dados para o período seleccionado.
                </div>

            @endforelse

        </div>

    </div>


    {{-- RANKING DE CLIENTES --}}

    <div class="chart-card mb-4">

        <div class="section-title">
            Ranking de clientes
        </div>

        <div class="section-description">
            Top 10 clientes por volume de SMS aceites
        </div>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>

                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Aceites</th>
                        <th>Entregues</th>
                        <th>Falhadas</th>
                        <th>Segmentos</th>
                        <th>Taxa de envio</th>
                        <th>Taxa de entrega</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($rankingContas as $index => $item)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>

                                <strong>

                                    {{ $nomesContas[$item['conta_id']]
                                        ?? 'Conta #' . $item['conta_id'] }}

                                </strong>

                            </td>

                            <td>{{ $numero($item['total']) }}</td>

                            <td>{{ $numero($item['aceites']) }}</td>

                            <td class="text-success">
                                {{ $numero($item['entregues']) }}
                            </td>

                            <td class="text-danger">
                                {{ $numero($item['falhadas']) }}
                            </td>

                            <td>
                                {{ $numero($item['segmentos_aceites']) }}
                            </td>

                            <td>
                                {{ $percentagem($item['taxa_envio']) }}
                            </td>

                            <td>
                                {{ $percentagem($item['taxa_entrega']) }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="9"
                                class="text-center text-muted">

                                Sem dados disponíveis.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- HISTÓRICO MENSAL --}}

    <div class="chart-card mb-4">

        <div class="section-title">
            Histórico mensal detalhado
        </div>

        <div class="section-description">
            Estatísticas por mês de criação das mensagens
        </div>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>

                    <tr>
                        <th>Mês</th>
                        <th>Total</th>
                        <th>Aceites</th>
                        <th>Entregues</th>
                        <th>Falhadas</th>
                        <th>Incertas</th>
                        <th>Rejeitadas</th>
                        <th>Taxa de envio</th>
                        <th>Taxa de entrega</th>
                        <th>Entrega / Aceites</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse(
                        array_reverse($historicoMensal) as $mes
                    )

                        <tr>

                            <td>
                                <strong>{{ $mes['label'] }}</strong>
                            </td>

                            <td>{{ $numero($mes['total']) }}</td>

                            <td>{{ $numero($mes['aceites']) }}</td>

                            <td class="text-success">
                                {{ $numero($mes['entregues']) }}
                            </td>

                            <td class="text-danger">
                                {{ $numero($mes['falhadas']) }}
                            </td>

                            <td class="text-warning">
                                {{ $numero($mes['incertas']) }}
                            </td>

                            <td>
                                {{ $numero($mes['rejeitadas']) }}
                            </td>

                            <td>
                                {{ $percentagem($mes['taxa_envio']) }}
                            </td>

                            <td>
                                {{ $percentagem($mes['taxa_entrega']) }}
                            </td>

                            <td>
                                {{ $percentagem(
                                    $mes['taxa_entrega_aceites']
                                ) }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="10"
                                class="text-center text-muted">

                                Sem dados disponíveis.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection



@push('scripts')

{{-- APEXCHARTS --}}

<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const mensal = @json($historicoMensal);

    const diario = @json($historicoDiario);

    const indicadores = @json($indicadores);

    const projecao = @json($projecao);

    const numero = (valor) => {

        if (valor === null || valor === undefined) {
            return '—';
        }

        return Number(valor).toLocaleString('pt-PT');

    };

    const percentagem = (valor) => {

        if (valor === null || valor === undefined) {
            return '—';
        }

        return Number(valor).toFixed(2) + '%';

    };

    if (typeof ApexCharts === 'undefined') {

        console.error('ApexCharts não foi carregado.');

        return;

    }

    const renderizar = (id, options) => {

        const elemento = document.querySelector(id);

        if (elemento) {

            new ApexCharts(elemento, options).render();

        }

    };

    const base = {

        chart: {
            height: 330,
            fontFamily: 'inherit',
            toolbar: {
                show: false
            },
            animations: {
                enabled: true
            }
        },

        dataLabels: {
            enabled: false
        },

        grid: {
            borderColor: '#e9edf2',
            strokeDashArray: 4
        },

        legend: {
            position: 'bottom',
            fontSize: '12px'
        },

        noData: {
            text: 'Sem dados disponíveis'
        }

    };


    /*
    |--------------------------------------------------------------------------
    | GRÁFICO MENSAL
    |--------------------------------------------------------------------------
    */

    renderizar('#graficoMensal', {

        ...base,

        chart: {
            ...base.chart,
            type: 'bar'
        },

        colors: [
            '#94a3b8',
            '#2563eb',
            '#16a34a',
            '#dc2626'
        ],

        series: [

            {
                name: 'Total',
                data: mensal.map(item => item.total)
            },

            {
                name: 'Aceites',
                data: mensal.map(item => item.aceites)
            },

            {
                name: 'Entregues',
                data: mensal.map(item => item.entregues)
            },

            {
                name: 'Falhadas',
                data: mensal.map(item => item.falhadas)
            }

        ],

        xaxis: {
            categories: mensal.map(item => item.label)
        },

        yaxis: {
            min: 0,
            labels: {
                formatter: numero
            }
        },

        plotOptions: {
            bar: {
                columnWidth: '65%',
                borderRadius: 3
            }
        },

        tooltip: {
            y: {
                formatter: numero
            }
        }

    });


    /*
    |--------------------------------------------------------------------------
    | DISTRIBUIÇÃO POR ESTADO
    |--------------------------------------------------------------------------
    */

    renderizar('#graficoEstados', {

        ...base,

        chart: {
            ...base.chart,
            type: 'donut'
        },

        labels: [
            'Entregues',
            'Falhadas',
            'Incertas',
            'Rejeitadas',
            'Enviadas',
            'Pendentes',
            'Processando'
        ],

        series: [

            indicadores.entregues,
            indicadores.falhadas,
            indicadores.incertas,
            indicadores.rejeitadas,
            indicadores.enviadas,
            indicadores.pendentes,
            indicadores.processando

        ],

        colors: [
            '#16a34a',
            '#dc2626',
            '#eab308',
            '#7c3aed',
            '#2563eb',
            '#94a3b8',
            '#06b6d4'
        ],

        plotOptions: {

            pie: {

                donut: {

                    size: '72%',

                    labels: {

                        show: true,

                        total: {

                            show: true,
                            showAlways: true,
                            label: 'Total',

                            formatter: function () {

                                return numero(indicadores.total);

                            }

                        }

                    }

                }

            }

        }

    });


    /*
    |--------------------------------------------------------------------------
    | TAXAS DE ENVIO E ENTREGA
    |--------------------------------------------------------------------------
    */

    renderizar('#graficoTaxas', {

        ...base,

        chart: {
            ...base.chart,
            type: 'line'
        },

        colors: [
            '#2563eb',
            '#16a34a',
            '#0d9488'
        ],

        series: [

            {
                name: 'Taxa de envio',
                data: mensal.map(item => item.taxa_envio)
            },

            {
                name: 'Taxa de entrega global',
                data: mensal.map(item => item.taxa_entrega)
            },

            {
                name: 'Entrega após aceitação',
                data: mensal.map(
                    item => item.taxa_entrega_aceites
                )
            }

        ],

        stroke: {
            width: 3,
            curve: 'straight'
        },

        markers: {
            size: 4
        },

        xaxis: {
            categories: mensal.map(item => item.label)
        },

        yaxis: {
            min: 0,
            max: 100,
            tickAmount: 5,
            labels: {
                formatter: valor => valor.toFixed(0) + '%'
            }
        },

        tooltip: {
            y: {
                formatter: percentagem
            }
        }

    });


    /*
    |--------------------------------------------------------------------------
    | PROJECÇÃO MENSAL
    |--------------------------------------------------------------------------
    */

    renderizar('#graficoProjecao', {

        ...base,

        chart: {
            ...base.chart,
            type: 'bar'
        },

        series: [

            {
                name: 'Mensagens',

                data: [

                    projecao.total_mes_anterior,
                    projecao.total_actual,
                    projecao.projecao_total

                ]
            }

        ],

        colors: [
            '#94a3b8',
            '#16a34a',
            '#2563eb'
        ],

        plotOptions: {

            bar: {

                horizontal: true,
                distributed: true,
                borderRadius: 5,
                barHeight: '45%'

            }

        },

        xaxis: {

            categories: [

                'Mês anterior',
                'Mês actual',
                'Projectado'

            ],

            labels: {
                formatter: numero
            }

        },

        legend: {
            show: false
        },

        dataLabels: {
            enabled: true,
            formatter: numero
        },

        tooltip: {
            y: {
                formatter: numero
            }
        }

    });


    /*
    |--------------------------------------------------------------------------
    | ACTIVIDADE DIÁRIA
    |--------------------------------------------------------------------------
    */

    renderizar('#graficoDiario', {

        ...base,

        chart: {
            ...base.chart,
            type: 'area'
        },

        colors: [
            '#2563eb',
            '#16a34a',
            '#dc2626'
        ],

        series: [

            {
                name: 'Aceites',
                data: diario.map(item => item.aceites)
            },

            {
                name: 'Entregues',
                data: diario.map(item => item.entregues)
            },

            {
                name: 'Falhadas',
                data: diario.map(item => item.falhadas)
            }

        ],

        stroke: {
            curve: 'straight',
            width: 2
        },

        fill: {

            type: 'gradient',

            gradient: {

                opacityFrom: 0.25,
                opacityTo: 0.02

            }

        },

        xaxis: {
            categories: diario.map(item => item.label)
        },

        yaxis: {

            min: 0,

            labels: {
                formatter: numero
            }

        },

        tooltip: {
            shared: true,
            y: {
                formatter: numero
            }
        }

    });

});

</script>

@endpush