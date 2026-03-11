@extends('layouts.merge.site')

@section('content')
    <div id="smooth-wrapper">
        <div id="smooth-content">

            <!-- Cabeçalho -->
            <section class="page-title">
                <div class="auto-container text-center">
                    <h1 class="title" style="color: #1E7F3E; font-weight: 700;">Inscrição no Evento</h1>
                    <p style="color: #FFA500;">Preencha os dados abaixo para garantir a sua vaga.</p>
                </div>
            </section>

            <!-- Formulário -->
            <section class="registration-form py-5">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="card shadow-sm p-4" style="border-radius: 20px; border-top: 8px solid #1E7F3E;">

                                <form action="{{ route('site.participants.store') }}" method="POST">
                                    @csrf

                                    <div class="row gy-4">

                                        {{-- Seleção do evento --}}
                                        <div class="col-12">
                                            <label class="form-label fw-bold" style="color: #1E7F3E;">Evento
                                                Selecionado</label>
                                            <select name="event_id" class="form-control form-select" required
                                                style="border-radius: 10px; padding: 12px;">
                                                @foreach ($events as $item)
                                                    <option value="{{ $item->id }}"
                                                        {{ isset($event) && $event->id == $item->id ? 'selected' : '' }}>
                                                        {{ $item->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- Nome --}}
                                        <div class="col-md-12">
                                            <label class="form-label fw-bold" style="color: #1E7F3E;">Nome Completo</label>
                                            <input type="text" name="name" class="form-control"
                                                placeholder="Ex: João Silva" required
                                                style="border-radius: 10px; padding: 12px;">
                                        </div>

                                        {{-- Email --}}
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold" style="color: #1E7F3E;">Email</label>
                                            <input type="email" name="email" class="form-control"
                                                placeholder="exemplo@gmail.com" required
                                                style="border-radius: 10px; padding: 12px;">
                                        </div>

                                        {{-- Telefone --}}
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold" style="color: #1E7F3E;">Telefone /
                                                WhatsApp</label>
                                            <input type="text" name="phone" class="form-control"
                                                placeholder="+244 9xx xxx xxx" required
                                                style="border-radius: 10px; padding: 12px;">
                                        </div>

                                        {{-- Botão submit --}}
                                        <div class="col-12 text-center pt-3">
                                            <button type="submit" class="btn text-white shadow-sm"
                                                style="background: linear-gradient(135deg, #FF8C00 0%, #FFA500 100%);border: none;border-radius: 8px;padding: 8px 30px;font-weight: 600;transition: all 0.3s ease;letter-spacing: 0.5px;">
                                                Confirmar Inscrição
                                            </button>


                                            <div class="mt-2">
                                                <a href="{{ route('site.event.index') }}" class="btn btn-link"
                                                    style="color: #666; text-decoration: none; font-size: 0.9rem;">
                                                    <i class="bi bi-arrow-left"></i> Cancelar e Voltar
                                                </a>
                                            </div>
                                        </div>

                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </div>
@endsection
