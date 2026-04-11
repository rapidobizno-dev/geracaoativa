@extends('layouts.app')

@section('content')
<div class="pt-4 pb-2">
    <h5 class="card-title text-center pb-0 fs-4">Login</h5>
    <p class="text-center small">Entre com seu email e senha</p>
</div>

<form method="POST" action="{{ route('login') }}" class="row g-3 needs-validation" novalidate>
    @csrf

    <div class="col-12">
        <label for="email" class="form-label">E-mail</label>
        <div class="input-group has-validation">
            <span class="input-group-text" id="inputGroupPrepend">@</span>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-12">
        <label for="password" class="form-label">Senha</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" required>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">Lembrar-me</label>
        </div>
    </div>

    <div class="col-12">
        <button class="btn btn-primary w-100" type="submit">Entrar</button>
    </div>

    @if (Route::has('password.request'))
        <div class="col-12 text-center">
            <p class="small mb-0">
                <a href="{{ route('password.request') }}">Esqueceu sua senha?</a>
            </p>
        </div>
    @endif
</form>
@endsection
