@extends('layouts.merge.dash')

@section('content')
<main id="main" class="main">

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">

                        <!-- HEADER -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title">Lista de Galerias</h5>

                            <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">
                                + Nova Galeria
                            </a>
                        </div>

                        <!-- SUCCESS -->
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- TABLE -->
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Título</th>
                                    <th>Slug</th>
                                    <th>Capa</th>
                                    <th>Imagens</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($galleries as $gallery)
                                    <tr>

                                        <!-- ID -->
                                        <th scope="row">{{ $gallery->id }}</th>

                                        <!-- TÍTULO -->
                                        <td>{{ $gallery->title }}</td>

                                        <!-- SLUG -->
                                        <td>{{ $gallery->slug ?? '---' }}</td>

                                        <!-- CAPA -->
                                        <td>
                                            @if($gallery->image)
                                                <img src="{{ asset('storage/'.$gallery->image) }}"
                                                     width="35"
                                                     height="35"
                                                     style="object-fit: cover; border-radius: 8px;">
                                            @else
                                                <span class="text-muted">---</span>
                                            @endif
                                        </td>

                                        <!-- IMAGENS DA GALERIA -->
                                        <td>
                                            @if($gallery->images->count() > 0)

                                                <div style="display:flex; gap:4px; flex-wrap:wrap; align-items:center;">

                                                    @foreach($gallery->images->take(3) as $img)
                                                        <img src="{{ asset('storage/'.$img->image_path) }}"
                                                             width="35"
                                                             height="35"
                                                             style="object-fit: cover; border-radius: 6px;">
                                                    @endforeach

                                                    @if($gallery->images->count() > 3)
                                                        <span class="badge bg-primary">
                                                            +{{ $gallery->images->count() - 3 }}
                                                        </span>
                                                    @endif

                                                </div>

                                            @else
                                                <span class="text-muted">Sem imagens</span>
                                            @endif
                                        </td>

                                        <!-- AÇÕES -->
                                        <td>

                                            <!-- VER -->
                                            <a href="{{ route('admin.galleries.show', $gallery->id) }}"
                                               class="btn btn-sm btn-info"
                                               title="Detalhes">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <!-- EDITAR -->
                                            <a href="{{ route('admin.galleries.edit', $gallery->id) }}"
                                               class="btn btn-sm btn-warning"
                                               title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <!-- DELETE -->
                                            <form action="{{ route('admin.galleries.destroy', $gallery->id) }}"
                                                  method="POST"
                                                  style="display:inline-block">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Deseja eliminar esta galeria?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>

                                            </form>

                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                        <!-- END TABLE -->

                    </div>
                </div>

            </div>
        </div>
    </section>

</main>
@endsection
