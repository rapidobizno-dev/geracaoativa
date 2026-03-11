@extends('layouts.merge.dash')

@section('content')
    <main id="main" class="main">

        <div class="pagetitle">
            <h1>Detalhes do Membro da Equipa</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.teams.list') }}">Lista de Membros</a></li>
                    <li class="breadcrumb-item active">Detalhes</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="card shadow-sm">
                        <div class="card-body pt-3">
                            <h5 class="card-title text-center mb-4">{{ $teamMember->name }}</h5>

                            <!-- Foto do membro CORRIGIDA -->
                            <div class="text-center mb-4">
                                @if ($teamMember->photo && file_exists(public_path('img/teams/' . $teamMember->photo)))
                                    <img src="{{ asset('img/teams/' . $teamMember->photo) }}" 
                                         class="img-fluid rounded border"
                                         style="max-height: 250px; width: auto; object-fit: cover;" 
                                         alt="{{ $teamMember->name }}">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center mx-auto rounded border"
                                         style="height: 200px; width: 200px;">
                                        <i class="bi bi-person text-secondary" style="font-size: 3rem;"></i>
                                        <span class="ms-2 text-muted small">Sem imagem</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Detalhes em Tabela para melhor leitura -->
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <tbody>
                                        <tr>
                                            <th style="width: 30%">ID:</th>
                                            <td>#{{ $teamMember->id }}</td>
                                        </tr>
                                        <tr>
                                            <th>Nome Completo:</th>
                                            <td>{{ $teamMember->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Posição/Cargo:</th>
                                            <td>
                                                <span class="badge bg-info text-dark">
                                                    {{ $teamMember->position->name ?? 'Não Informada' }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Data de Registo:</th>
                                            <td>{{ $teamMember->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Última Atualização:</th>
                                            <td>{{ $teamMember->updated_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Ações -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('admin.teams.list') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Voltar à Lista
                                </a>
                                <a href="{{ route('admin.teams.edit', $teamMember->id) }}" class="btn btn-primary">
                                    <i class="bi bi-pencil"></i> Editar Dados
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>
@endsection
