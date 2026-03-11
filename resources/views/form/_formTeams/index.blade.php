<main id="main" class="main">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Cadastro de Membro da Equipe</h5>

            <form class="row g-3" method="POST" action="{{ route('admin.teams.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Nome -->
                <div class="col-md-12 mb-3">
                    <input 
                        type="text" 
                        name="name" 
                        class="form-control @error('name') is-invalid @enderror" 
                        placeholder="Nome do Membro" 
                        value="{{ old('name') }}">
                    @error('name')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Posição (select) -->
                <div class="col-md-12 mb-3">
                    <select 
                        name="position_id" 
                        class="form-select @error('position_id') is-invalid @enderror">
                        <option value="">-- Selecione a Posição --</option>
                        @foreach($positions as $position)
                            <option value="{{ $position->id }}" {{ old('position_id') == $position->id ? 'selected' : '' }}>
                                {{ $position->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('position_id')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Foto -->
                <div class="col-md-12 mb-3">
                    <input 
                        type="file" 
                        name="photo" 
                        class="form-control @error('photo') is-invalid @enderror" 
                        accept="image/*">
                    @error('photo')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Botão de envio -->
                <div class="text-center">
                    <button type="submit" class="btn btn-primary">
                        Cadastrar Membro
                    </button>
                </div>

            </form>

        </div>
    </div>
</main>