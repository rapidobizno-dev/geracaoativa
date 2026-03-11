@extends('layouts.merge.site')

@section('content')
    <div id="smooth-wrapper">
        <div id="smooth-content">
            
            <!-- Cabeçalho da Página -->
            <section class="page-title" style="background-image: url({{ asset('site/assets/img/digital.jpg') }}); padding: 80px 0; background-size: cover;">
                <div class="auto-container text-center">
                    <h1 class="title" style="color: #1E7F3E; font-weight: 700;">Detalhes do Evento</h1>
                    <ul class="page-breadcrumb d-flex justify-content-center list-unstyled gap-2">
                        <li><a href="{{ route('site.event.index') }}" style="color: #FFA500; text-decoration: none;">Eventos</a></li>
                        <li style="color: #1E7F3E;">/</li>
                        <li style="color: #1E7F3E;">{{ $event->name }}</li>
                    </ul>
                </div>
            </section>

            <!-- Secção de Detalhes -->
            <section class="event-details py-5" style="background-color: #f9f9f9;">
                <div class="container">
                    <!-- O segredo está no d-flex e align-items-stretch -->
                    <div class="row g-4 d-flex align-items-stretch">
                        
                        <!-- Coluna da Imagem (col-lg-4) -->
                        <div class="col-lg-4 col-md-12 d-flex">
                            <div class="image-box shadow-sm w-100" style="border: 3px solid #1E7F3E; border-radius: 15px; overflow: hidden; background: #fff;">
                                <img src="{{ asset('img/events/' . $event->image) }}" 
                                     alt="{{ $event->name }}" 
                                     class="img-fluid w-100 h-100" 
                                     style="object-fit: cover; min-height: 400px;">
                            </div>
                        </div>

                        <!-- Coluna de Informações (col-lg-8) -->
                        <div class="col-lg-8 col-md-12 d-flex">
                            <div class="info-card p-4 shadow-sm w-100" style="background: #ffffff; border-radius: 20px; border-top: 8px solid #FFA500; display: flex; flex-direction: column;">
                                
                                <h2 class="mb-4" style="color: #1E7F3E; font-weight: 800; border-bottom: 2px solid #f1f1f1; padding-bottom: 15px; overflow-wrap: break-word;">
                                    {{ $event->name }}
                                </h2>
                                
                                <!-- Meta Informações -->
                                <div class="row mb-4">
                                    <div class="col-sm-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="icon-circle me-3 text-white d-flex align-items-center justify-content-center" 
                                                 style="background: #FFA500; width: 45px; height: 45px; border-radius: 10px; flex-shrink: 0;">
                                                <i class="bi bi-calendar-event fs-5"></i>
                                            </div>
                                            <div style="min-width: 0;">
                                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Data e Hora</small>
                                                <span style="color: #333; font-weight: 700;">
                                                    {{ \Carbon\Carbon::parse($event->date)->format('d/m/Y \à\s H:i') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="icon-circle me-3 text-white d-flex align-items-center justify-content-center" 
                                                 style="background: #1E7F3E; width: 45px; height: 45px; border-radius: 10px; flex-shrink: 0;">
                                                <i class="bi bi-geo-alt fs-5"></i>
                                            </div>
                                            <div style="min-width: 0;">
                                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Localização</small>
                                                <span style="color: #333; font-weight: 700; overflow-wrap: break-word;">
                                                    {{ $event->location ?? 'Sede Geração Ativa' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Descrição que cresce -->
                                <div class="description-box mb-5" style="flex-grow: 1; width: 100%; overflow-wrap: break-word;">
                                    <h5 style="color: #1E7F3E; font-weight: 700; margin-bottom: 15px;">Sobre o Evento</h5>
                                    <div class="text-muted" style="line-height: 1.7; font-size: 1rem; text-align: justify;">
                                        {!! nl2br(e($event->description)) !!}
                                    </div>
                                </div>

                                <!-- Botões fixos no fundo -->
                                <div class="d-flex flex-wrap gap-3 pt-4 border-top mt-auto">
                                    <a href="{{ route('site.participants.create', $event->id) }}" 
                                       class="btn btn-lg text-white px-5" 
                                       style="background: #FFA500; border-radius: 8px; font-weight: bold;">
                                        Inscrição
                                    </a>
                                    <a href="{{ route('site.event.index') }}" class="btn btn-lg btn-outline-secondary px-4" style="border-radius: 8px;">
                                        Voltar
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
