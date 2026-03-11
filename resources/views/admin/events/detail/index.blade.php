@extends('layouts.merge.dash')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row mb-2">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Detalhes do Evento</h3>
                <p class="text-subtitle text-muted">Informações completas do evento selecionado.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first text-end">
                <a href="{{ route('admin.events.list') }}" class="btn btn-outline-primary me-2">
                    <i class="bi bi-list"></i> Listar Eventos
                </a>
                <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-primary">
                    <i class="bi bi-pencil-square"></i> Editar Evento
                </a>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="row justify-content-start">
            <!-- Coluna menor e com offset para mover à direita -->
            <div class="col-lg-8 offset-lg-2 col-md-10 col-sm-12">
                <div class="card shadow-sm">
                    <div class="row g-0">
                        <!-- Imagem do evento -->
                        <div class="col-md-4 text-center p-3">
                            @if ($event->image)
                                <img src="{{ asset('img/events/' . $event->image) }}" 
                                     class="img-fluid rounded shadow" 
                                     style="max-height: 220px; object-fit: cover;" 
                                     alt="Imagem do Evento">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center rounded"
                                     style="height: 220px;">
                                    <span class="text-muted">Sem imagem</span>
                                </div>
                            @endif
                        </div>

                        <!-- Detalhes do evento -->
                        <div class="col-md-8">
                            <div class="card-body">
                                <h4 class="card-title mb-3">{{ $event->name }}</h4>

                                <div class="row mb-2">
                                    <div class="col-4 fw-bold"><i class="bi bi-calendar-event"></i> Data:</div>
                                    <div class="col-8">{{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}</div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-4 fw-bold"><i class="bi bi-clock"></i> Horário:</div>
                                    <div class="col-8">{{ \Carbon\Carbon::parse($event->date)->format('H:i') }}</div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-4 fw-bold"><i class="bi bi-geo-alt"></i> Local:</div>
                                    <div class="col-8">{{ $event->location }}</div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-4 fw-bold"><i class="bi bi-tags"></i> Categoria:</div>
                                    <div class="col-8">{{ $event->category }}</div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-4 fw-bold"><i class="bi bi-card-text"></i> Descrição:</div>
                                    <div class="col-8">{!! $event->description !!}</div>
                                </div>

                                <div class="mt-3 text-end">
                                    <a href="{{ route('admin.events.list') }}" class="btn btn-secondary">
                                        <i class="bi bi-arrow-left"></i> Voltar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div> <!-- End row -->
                </div> <!-- End card -->
            </div> <!-- End col -->
        </div> <!-- End row -->
    </section>
</div>
@endsection