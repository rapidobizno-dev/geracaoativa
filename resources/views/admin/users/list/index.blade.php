@extends('layouts.merge.dash')

@section('content')
    <main id="main" class="main">

        <section class="section">
            <div class="row">
                <div class="col-lg-12">

                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title">Lista de Usuários</h5>
                                <div>
                                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-plus-lg"></i> Novo Usuário
                                    </a>
                                    
                                    <a href="{{ route('admin.users.report') }}" class="btn btn-secondary btn-sm ms-1">
                                        <i class="bi bi-save"></i> Relatório
                                    </a>

                                </div>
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
                                        <th>Nome</th>
                                        <th>E-mail</th>
                                        <th>Função</th>
                                        <th style="width: 15%" class="text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                        <tr>
                                            <th scope="row">{{ $user->id }}</th>
                                            <td><strong>{{ $user->name }}</strong></td>
                                            <td>{{ $user->email }}</td>
                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    {{ $user->role ?? 'Usuário' }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.users.show', $user->id) }}"
                                                       class="btn btn-sm btn-outline-info" title="Detalhes">
                                                        <i class="bi bi-eye"></i>
                                                    </a>

                                                    <a href="{{ route('admin.users.edit', $user->id) }}"
                                                       class="btn btn-sm btn-outline-warning" title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>

                                                    <form action="{{ route('admin.users.destroy', $user->id) }}"
                                                          method="POST" style="display:inline-block">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                                title="Apagar"
                                                                onclick="return confirm('Deseja realmente apagar este usuário?')">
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
