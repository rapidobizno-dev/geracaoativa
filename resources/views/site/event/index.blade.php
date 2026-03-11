@extends('layouts.merge.site')

@section('content')
    <div id="smooth-wrapper">
        <div id="smooth-content">
            <!-- Start main-content -->
            <section class="page-title" style="background-image: url({{ asset('site/assets/img/digital.jpg') }});">
                <div class="auto-container">
                    <div class="title-outer text-center">
                        <h1 class="title" style="color: #1E7F3E;">Eventos Gerais</h1>
                        <ul class="page-breadcrumb">
                            <li><a href="/" style="color: #FFA500;">Início</a></li>
                            <li style="color: #1E7F3E;">Eventos</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Featured Products -->
            <section class="featured-products py-5">
                <div class="auto-container">
                    <div class="mixitup-gallery">
                        <div class="filter-list row justify-content-center">
                            
                            @forelse ($events as $item)
                                <div class="product-block col-lg-3 col-md-6 col-sm-12 mb-4 d-flex">
                                    <div class="inner-box text-center flex-fill p-3" 
                                         style="border: 2px solid #1E7F3E; border-radius: 15px; background: #fff; transition: 0.3s;">
                                        
                                        <!-- Imagem do Evento -->
                                        <div class="image mb-3">
                                            <a href="{{ route('site.event.detail', $item->slug) }}">
                                                <img src="{{ asset('img/events/' . $item->image) }}"
                                                    alt="{{ $item->name }}" 
                                                    class="img-fluid rounded" 
                                                    style="height: 200px; width: 100%; object-fit: cover;">
                                            </a>
                                        </div>

                                        <!-- Conteúdo -->
                                        <div class="content">
                                            <h4 class="mb-2">
                                                <a href="{{ route('site.event.detail', $item->slug) }}" style="color: #1E7F3E; font-weight: bold;">
                                                    {{ $item->name }}
                                                </a>
                                            </h4>
                                            <p class="small mb-3" style="color: #FFA500;">
                                                <i class="bi bi-calendar-event"></i> 
                                                {{ \Carbon\Carbon::parse($item->date)->format('d/m/Y H:i') }}
                                            </p>
                                        </div>

                                        <!-- Botões de Ação -->
                                        <div class="d-grid gap-2 mt-auto">
                                            <a href="{{ route('site.event.detail', $item->slug) }}" 
                                               class="btn btn-sm" 
                                               style="border: 1px solid #1E7F3E; color: #1E7F3E; border-radius: 8px;">
                                                <i class="bi bi-info-circle"></i> Detalhes
                                            </a>
                                            <a href="{{ route('site.participants.create', $item->id) }}" 
                                               class="btn btn-sm text-white" 
                                               style="background-color: #FFA500; border-radius: 8px;">
                                                <i class="bi bi-pencil-square"></i> Inscreva-se
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="text-center my-5 p-5 rounded-3 shadow"
                                        style="background: #1E7F3E; color: #fff;">
                                        <h2 class="mb-2 text-white">Nenhum Evento Disponível</h2>
                                        <p class="mb-0 text-white">Por enquanto não há eventos cadastrados no sistema.</p>
                                    </div>
                                </div>
                            @endforelse

                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
