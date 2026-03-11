<main id="main" class="main">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Cadastro de Evento</h5>

            <form class="row g-3" method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Nome do Evento -->
                <div class="col-md-12 mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Nome do Evento"
                        value="{{ old('name', $event->name ?? '') }}" required>
                </div>

                <!-- Categoria -->
                <div class="col-md-12 mb-3">
                    <input type="text" name="category" class="form-control" placeholder="Categoria"
                        value="{{ old('category', $event->category ?? '') }}" required>
                </div>

                <!-- Linha para Data e Local -->
                <div class="row">
                    <!-- Data do Evento -->
                    <div class="col-md-6 mb-3">
                        <label for="date" class="form-label">Data do Evento</label>
                        <input type="date" name="date" id="date" class="form-control"
                            value="{{ old('date', $event->date ?? '') }}" required>
                    </div>

                    <!-- Local -->
                    <div class="col-md-6 mb-3">
                        <label for="location" class="form-label">Local do Evento</label>
                        <input type="text" name="location" id="location" class="form-control"
                            placeholder="Local do Evento" value="{{ old('location', $event->location ?? '') }}"
                            required>
                    </div>
                </div>

                <!-- Descrição -->
                <div class="col-md-12 mb-3">
                    <textarea name="description" class="form-control" rows="5" placeholder="Descrição do Evento">{{ old('description', $event->description ?? '') }}</textarea>
                </div>

                <!-- Imagem -->
                <div class="col-md-12 mb-3">
                    <label for="image" class="form-label">Imagem do Evento</label>
                    <input type="file" id="image" name="image"
                        class="form-control @error('image') is-invalid @enderror" accept="image/*">

                    {{-- Corrigido de 'photo' para 'image' --}}
                    @error('image')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <!-- Botão de Submit -->
                <div class="text-center">
                    <button type="submit" class="btn btn-primary">
                        Cadastrar Evento
                    </button>
                </div>

            </form>

        </div>
    </div>
</main>
