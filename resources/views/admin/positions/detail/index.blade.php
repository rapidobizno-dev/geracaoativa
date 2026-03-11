@extends('layouts.merge.dash')

@section('content')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Detalhes da Posição</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.positions.list') }}">Lista de Posições</a></li>
                <li class="breadcrumb-item active">Detalhes</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $position->name }}</h5>

                        <!-- Detalhes -->
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <strong>ID:</strong> {{ $position->id }}
                            </li>
                            <li class="list-group-item">
                                <strong>Nome:</strong> {{ $position->name }}
                            </li>
                            <li class="list-group-item">
                                <strong>Descrição:</strong> {{ $position->description ?? 'Não Informada' }}
                            </li>
                            <li class="list-group-item">
                                <strong>Criado em:</strong> {{ $position->created_at->format('d/m/Y H:i') }}
                            </li>
                            <li class="list-group-item">
                                <strong>Atualizado em:</strong> {{ $position->updated_at->format('d/m/Y H:i') }}
                            </li>
                        </ul>

                        <!-- Botão voltar -->
                        <div class="mt-3">
                            <a href="{{ route('admin.positions.list') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Voltar
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
</main>
@endsection