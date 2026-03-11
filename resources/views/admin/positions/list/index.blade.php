@extends('layouts.merge.dash')

@section('content')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Data Tables</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title">Lista de Cargo</h5>
                            <!-- Botão Novo -->
                            <a href="{{ route('admin.positions.create') }}" class="btn btn-primary">
                                + Novo
                            </a>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- Table -->
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nome</th>
                                    <th>Descrição</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($positions as $position)
                                    <tr>
                                        <th scope="row">{{ $position->id }}</th>
                                        <td>{{ $position->name }}</td>
                                        <td>{{ Str::limit($position->description, 50) }}</td>
                                        <td>
                                            <!-- Detalhes (Olho) -->
                                            <a href="{{ route('admin.positions.show', $position->id) }}" class="btn btn-sm btn-info" title="Detalhes">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <!-- Editar (Lápis) -->
                                            <a href="{{ route('admin.positions.edit', $position->id) }}" class="btn btn-sm btn-warning" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <!-- Deletar (Balde) -->
                                            <form action="{{ route('admin.positions.destroy', $position->id) }}" method="POST" style="display:inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Deletar" onclick="return confirm('Deseja realmente deletar?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!-- End Table -->

                    </div>
                </div>

            </div>
        </div>
    </section>
</main>
@endsection