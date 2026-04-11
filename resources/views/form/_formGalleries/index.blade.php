<main id="main" class="main">

    <div class="card">
        <div class="card-body">

            <h5 class="card-title">Cadastro de Galeria</h5>

            <form class="row g-3"
                  method="POST"
                  action="{{ route('admin.galleries.store') }}"
                  enctype="multipart/form-data">

                @csrf

                <!-- TÍTULO -->
                <div class="col-md-12 mb-3">
                    <input
                        type="text"
                        name="title"
                        class="form-control @error('title') is-invalid @enderror"
                        placeholder="Título da Galeria"
                        value="{{ old('title') }}">

                    @error('title')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <!-- IMAGEM DE CAPA -->
                <div class="col-md-12 mb-3">
                    <label class="form-label">Imagem de Capa</label>

                    <input
                        type="file"
                        name="image"
                        class="form-control @error('image') is-invalid @enderror"
                        accept="image/*">

                    @error('image')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <!-- IMAGENS DA GALERIA -->
                <div class="col-md-12 mb-3">
                    <label class="form-label">Imagens da Galeria</label>

                    <input
                        type="file"
                        name="images[]"
                        class="form-control @error('images') is-invalid @enderror"
                        multiple
                        accept="image/*">

                    @error('images')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror

                    @error('images.*')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <!-- BOTÃO -->
                <div class="text-center">
                    <button type="submit" class="btn btn-primary">
                        Criar Galeria
                    </button>
                </div>

            </form>

        </div>
    </div>

</main>
