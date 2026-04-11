<div class="row">

    {{-- Nome --}}
    <div class="col-md-12">
        <div class="form-group">
            <label for="name">Nome</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                value="{{ old('name', $user->name ?? '') }}" placeholder="Nome do Utilizador" required autocomplete="name"
                autofocus>
            @error('name')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    {{-- Função --}}
    <div class="col-md-12">
        <div class="form-group">
            <label for="role">Função</label>
            <select class="form-control @error('role') is-invalid @enderror" id="role" name="role" required>
                <option value="" >Selecione a função</option>
                <option value="admin" {{ ($user->role ?? '') == 'admin' ? 'selected':''}}>Administrador</option>
                <option value="editor" {{ ($user->role ?? '') == 'editor' ? 'selected':''}}>Editor</option>
            </select>
            @error('role')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    {{-- Email --}}
    <div class="col-md-12">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email"
                class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email ?? '') }}"
                required autocomplete="email">
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>

    @empty($user)
    {{-- Palavra-passe --}}
    <div class="col-md-12">
        <div class="form-group">
            <label for="password">Palavra-passe </label>
            <input type="password" name="password" id="password"
                class="form-control @error('password') is-invalid @enderror" {{ isset($user) ? '' : 'required' }}
                autocomplete="new-password">
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
        {{-- Confirmar Palavra-passe --}}
        <div class="col-md-12">
            <div class="form-group">
                <label for="password-confirmation">Confirmar Palavra-passe</label>
                <input type="password" value="{{ old('password_confirmation', $user->password ?? '') }}"
                    name="password_confirmation" id="password-confirm" class="form-control" required
                    autocomplete="new-password">
            </div>
        </div>
    @endempty

    {{-- Botão --}}
    <div class="col-12 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary me-1 mb-1">
            Salvar
        </button>
    </div>

</div>
