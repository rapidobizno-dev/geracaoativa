@extends('layouts.merge.dash')

@section('content')
    <main id="main" class="main">

        <div class="pagetitle">
            <h1>Data Tables</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dash') }}">Home</a></li>
                    <li class="breadcrumb-item active">Eventos</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">

                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title">Lista de Eventos</h5>
                                <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                                    + Novo
                                </a>
                            </div>

                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <table class="table datatable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nome</th>
                                        <th>Categoria</th>
                                        <th>Data</th>
                                        <th>Local</th>
                                        <th>Imagem</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($events as $item)
                                        <tr>
                                            <th scope="row">{{ $item->id }}</th>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->category ?? 'Não Informada' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->date)->format('d/m/Y H:i') }}</td>
                                            <td>{{ $item->location }}</td>

                                            <!-- Imagem -->
                                            <td>
                                                @if ($item->image)
                                                    <img src="{{ asset('storage/' . $item->image) }}" width="50"
                                                        height="50" style="object-fit: cover; border-radius: 5px;"
                                                        alt="{{ $item->name }}">
                                                @else
                                                    <span class="text-muted">Sem imagem</span>
                                                @endif
                                            </td>

                                            <!-- Ações -->
                                            <td>
                                                <a href="{{ route('admin.events.show', $item->id) }}"
                                                    class="btn btn-sm btn-info" title="Detalhes">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                <a href="{{ route('admin.events.edit', $item->id) }}"
                                                    class="btn btn-sm btn-warning" title="Editar">
                                                    <i class="bi bi-pencil"></i>
                                                </a>

                                                <form action="{{ route('admin.events.destroy', $item->id) }}"
                                                    method="POST" style="display:inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Deletar"
                                                        onclick="return confirm('Deseja realmente deletar?')">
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
