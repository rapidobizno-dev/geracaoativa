@extends('layouts.merge.dash')

@section('content')
    <main id="main" class="main">

        <div class="pagetitle">
            <h1>Equipa</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dash') }}">Home</a></li>
                    <li class="breadcrumb-item active">Membros da Equipa</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">

                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title">Lista de Membros da Equipa</h5>
                                <a href="{{ route('admin.teams.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg"></i> Novo Membro
                                </a>
                            </div>

                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="bi bi-check-circle me-1"></i>
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <table class="table datatable table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 5%">#</th>
                                        <th style="width: 10%">Foto</th>
                                        <th>Nome</th>
                                        <th>Posição/Cargo</th>
                                        <th style="width: 15%" class="text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($teamMembers as $member)
                                        <tr>
                                            <th scope="row">{{ $member->id }}</th>
                                            
                                            <!-- Foto CORRIGIDA para o caminho img/teams/ -->
                                            <td>
                                                @if ($member->photo && file_exists(public_path('img/teams/' . $member->photo)))
                                                    <img src="{{ asset('img/teams/' . $member->photo) }}" 
                                                         width="50" height="50" 
                                                         style="object-fit: cover; border-radius: 8px; border: 1px solid #ddd;"
                                                         alt="{{ $member->name }}">
                                                @else
                                                    <div class="bg-light d-flex align-items-center justify-content-center rounded" 
                                                         style="width: 50px; height: 50px; border: 1px dashed #ccc;">
                                                        <i class="bi bi-person text-muted"></i>
                                                    </div>
                                                @endif
                                            </td>

                                            <td><strong>{{ $member->name }}</strong></td>
                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    {{ $member->position->name ?? 'Não Informada' }}
                                                </span>
                                            </td>

                                            <!-- Ações -->
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.teams.show', $member->id) }}"
                                                        class="btn btn-sm btn-outline-info" title="Detalhes">
                                                        <i class="bi bi-eye"></i>
                                                    </a>

                                                    <a href="{{ route('admin.teams.edit', $member->id) }}"
                                                        class="btn btn-sm btn-outline-warning" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>

                                                    <form action="{{ route('admin.teams.destroy', $member->id) }}"
                                                        method="POST" style="display:inline-block">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                            title="Apagar"
                                                            onclick="return confirm('Deseja realmente apagar este membro?')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>
@endsection
