@extends('layouts.merge.dash')

@section('content')

<div class="page-heading">

    <div class="page-title">
        <div class="row mb-2">

            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Detalhes da Galeria</h3>
                <p class="text-subtitle text-muted">Informações completas da galeria selecionada.</p>
            </div>

            <div class="col-12 col-md-6 order-md-2 order-first text-end">

                <a href="{{ route('admin.galleries.list') }}" class="btn btn-outline-primary me-2">
                    <i class="bi bi-list"></i> Listar Galerias
                </a>

                <a href="{{ route('admin.galleries.edit', $gallery->id) }}" class="btn btn-primary">
                    <i class="bi bi-pencil-square"></i> Editar Galeria
                </a>

            </div>

        </div>
    </div>

    <section class="section">

        <div class="row justify-content-center">


   <div class="col-lg-9 offset-lg-3 col-md-10 ">

                <div class="card shadow-sm">

                    <div class="card-body">

                        <!-- Título -->
                        <h4 class="card-title mb-3">{{ $gallery->title }}</h4>

                        <!-- Slug -->
                        <div class="row mb-2">
                            <div class="col-3 fw-bold">
                                <i class="bi bi-link-45deg"></i> Slug:
                            </div>
                            <div class="col-9">
                                {{ $gallery->slug ?? '---' }}
                            </div>
                        </div>

                        <!-- Capa -->
                        <div class="row mb-3">
                            <div class="col-3 fw-bold">
                                <i class="bi bi-image"></i> Capa:
                            </div>
                            <div class="col-9">

                                @if($gallery->image)
                                    <img src="{{ asset('storage/'.$gallery->image) }}"
                                         class="img-fluid rounded shadow"
                                         style="max-height: 90px;">
                                @else
                                    <span class="text-muted">Sem imagem de capa</span>
                                @endif

                            </div>
                        </div>

                        <!-- Total de imagens -->
                        <div class="row mb-3">
                            <div class="col-3 fw-bold">
                                <i class="bi bi-images"></i> Total de Imagens:
                            </div>
                            <div class="col-9">
                                <span class="badge bg-primary">
                                    {{ $gallery->images->count() }}
                                </span>
                            </div>
                        </div>

                        <!-- GALERIA DE IMAGENS -->
                        <div class="mt-4">

                            <h5 class="mb-3">
                                <i class="bi bi-grid"></i> Imagens da Galeria
                            </h5>

                            <div class="row">

                                @foreach($gallery->images as $img)
                                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">

                                        <div class="card shadow-sm">

                                            <img src="{{ asset('storage/'.$img->image_path) }}"
                                                 class="img-fluid rounded"
                                                 style="height: 90px; object-fit: cover;">

                                        </div>

                                    </div>
                                @endforeach

                            </div>

                        </div>

                        <!-- Botão voltar -->
                        <div class="mt-4 text-end">
                            <a href="{{ route('admin.galleries.list') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Voltar
                            </a>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection
