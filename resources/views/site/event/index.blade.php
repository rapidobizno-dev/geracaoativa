@extends('layouts.merge.site')

@section('content')
<!-- Agenda de Eventos Sociais Geração Ativa -->
<section id="agenda-social" class="agenda section" style="padding-top:120px;">

    <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="section-title text-center mb-5">
            <h2>Agenda de Ações Sociais</h2>
            <p>Participe dos workshops e atividades sociais promovidos pela Geração Ativa.</p>
        </div>

        <div class="row gy-4">

            <!-- Workshop Estigma e Discriminação -->
            <div class="col-md-6">
                <div class="event-card p-4 shadow-sm rounded" data-aos="fade-up" data-aos-delay="100">
                    <h4 class="event-title">Workshop: Estigma e Discriminação</h4>
                    <p class="event-date"><i class="bi bi-calendar-event"></i> 15 de Março de 2026</p>
                    <p class="event-time"><i class="bi bi-clock"></i> 14:00 - 17:00</p>
                    <p class="event-description">Discussão sobre estigma e discriminação em diversas comunidades, promovendo inclusão e empatia.</p>
                    <a href="{{ route('inscricao') }}" class="btn btn-primary btn-sm mt-2">Inscreva-se</a>
                </div>
            </div>

            <!-- Workshop HIV e Saúde -->
            <div class="col-md-6">
                <div class="event-card p-4 shadow-sm rounded" data-aos="fade-up" data-aos-delay="200">
                    <h4 class="event-title">Workshop: HIV e Prevenção</h4>
                    <p class="event-date"><i class="bi bi-calendar-event"></i> 20 de Março de 2026</p>
                    <p class="event-time"><i class="bi bi-clock"></i> 09:00 - 12:00</p>
                    <p class="event-description">Sessão educativa sobre HIV, formas de prevenção e combate à discriminação de pessoas vivendo com HIV.</p>
                    <a href="{{ route('inscricao') }}" class="btn btn-primary btn-sm mt-2">Inscreva-se</a>
                </div>
            </div>

            <!-- Campanha de Sensibilização Comunitária -->
            <div class="col-md-6">
                <div class="event-card p-4 shadow-sm rounded" data-aos="fade-up" data-aos-delay="300">
                    <h4 class="event-title">Campanha de Sensibilização Comunitária</h4>
                    <p class="event-date"><i class="bi bi-calendar-event"></i> 25 de Março de 2026</p>
                    <p class="event-time"><i class="bi bi-clock"></i> 10:00 - 13:00</p>
                    <p class="event-description">Atividades na comunidade para conscientização sobre direitos humanos, inclusão e igualdade social.</p>
                    <a href="{{ route('inscricao') }}" class="btn btn-primary btn-sm mt-2">Inscreva-se</a>
                </div>
            </div>

            <!-- Workshop sobre Saúde Mental -->
            <div class="col-md-6">
                <div class="event-card p-4 shadow-sm rounded" data-aos="fade-up" data-aos-delay="400">
                    <h4 class="event-title">Workshop: Saúde Mental e Bem-Estar</h4>
                    <p class="event-date"><i class="bi bi-calendar-event"></i> 28 de Março de 2026</p>
                    <p class="event-time"><i class="bi bi-clock"></i> 15:00 - 18:00</p>
                    <p class="event-description">Debate e atividades práticas sobre saúde mental, prevenção de stress e apoio psicológico em comunidades.</p>
                    <a href="{{ route('inscricao') }}" class="btn btn-primary btn-sm mt-2">Inscreva-se</a>
                </div>
            </div>

        </div>

    </div>

</section>
@endsection
