<main id="main" class="main">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Cadastro de posição</h5>

            <form class="row g-3" method="POST" action="{{ route('admin.positions.store') }}">

                @csrf

                <div class="col-md-12 mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Nome"
                        value="{{ old('name', $position->name ?? '') }}">
                </div>

                <div class="col-md-12 mb-3">
                    <textarea name="description" class="form-control" rows="5" placeholder="Descrição">{{ old('description', $position->description ?? '') }}</textarea>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary">
                        Cadastrar
                    </button>
                </div>

            </form>

        </div>
    </div>
</main>
