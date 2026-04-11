@extends('layouts.merge.dash')

@section('content')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dash') }}">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">

            <!-- Cards lado esquerdo -->
            <div class="col-lg-8">
                <div class="row">

                    <!-- Card: Eventos -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card sales-card">
                            <div class="card-body">
                                <h5 class="card-title">Eventos</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-calendar-event"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>{{ $totalEventos }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card: Usuários -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card revenue-card">
                            <div class="card-body">
                                <h5 class="card-title">Usuários</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-people"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>{{ $totalUsers }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card: Voluntários (valor fixo ou 0) -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card customers-card">
                            <div class="card-body">
                                <h5 class="card-title">Voluntários</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-person-heart"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>{{ $totalVolunteers }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gráfico de Visitas (linha) -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Visitas ao Site <span>/ {{ date('Y') }}</span></h5>
                                <div id="visitsChart"></div>
                                <script>
                                    document.addEventListener("DOMContentLoaded", () => {
                                        new ApexCharts(document.querySelector("#visitsChart"), {
                                            series: [{
                                                name: 'Visitas',
                                                data: @json($visitsData)
                                            }],
                                            chart: {
                                                height: 350,
                                                type: 'line',
                                                toolbar: { show: false }
                                            },
                                            xaxis: {
                                                categories: @json($months)
                                            },
                                            stroke: { curve: 'smooth', width: 2 },
                                            colors: ['#4154f1'],
                                            fill: {
                                                type: "gradient",
                                                gradient: {
                                                    shadeIntensity: 1,
                                                    opacityFrom: 0.3,
                                                    opacityTo: 0.4,
                                                    stops: [0, 90, 100]
                                                }
                                            }
                                        }).render();
                                    });
                                </script>
                            </div>
                        </div>
                    </div>

                </div>
            </div> <!-- Fim col-lg-8 -->

            <!-- Coluna direita -->
            <div class="col-lg-4">

                <!-- Card de Total de Testemunhos (comentado, mas sem erro) -->
                <div class="card info-card">
                    <div class="card-body">
                        <h5 class="card-title">Testemunhos</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-chat-quote"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $totalTestimonials }}</h6>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gráfico de Visitas por Cidade (Pizza) -->
                @if(count($visitsByCity) > 0)
                <div class="card">
                    <div class="card-body pb-0">
                        <h5 class="card-title">Visitas por Localidade</h5>
                        <div id="cityChart" style="min-height: 300px;"></div>
                        <script>
                            document.addEventListener("DOMContentLoaded", () => {
                                const cityData = @json($visitsByCity);
                                const labels = Object.keys(cityData);
                                const values = Object.values(cityData);
                                echarts.init(document.querySelector("#cityChart")).setOption({
                                    tooltip: { trigger: 'item' },
                                    legend: { top: '5%', left: 'center' },
                                    series: [{
                                        name: 'Visitas',
                                        type: 'pie',
                                        radius: ['40%', '70%'],
                                        data: labels.map((name, i) => ({ name, value: values[i] }))
                                    }]
                                });
                            });
                        </script>
                    </div>
                </div>
                @endif

                <!-- Bloco de Atividade Recente removido (pois não temos testemunhos) -->
            </div> <!-- Fim col-lg-4 -->

        </div>
    </section>

</main>
@endsection
