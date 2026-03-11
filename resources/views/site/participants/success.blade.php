@extends('layouts.merge.site')

@section('content')
    <div class="container text-center" style="padding-top: 100px; padding-bottom: 50px;">
        <h3 class="mb-4" style="color: #1E7F3E; font-weight: 700;">Inscrição realizada com sucesso!</h3>
        <p class="mb-4" style="color: #FFA500;">Apresente este QR Code no evento:</p>

        {{-- QR Code --}}
        <div class="mb-4">
            {!! QrCode::size(250)->generate(route('site.participants.checkin', $participant->id)) !!}
        </div>

        <div class="mt-4">
            <a href="{{ route('site.event.index') }}" class="btn shadow-sm text-white"
                style="background: linear-gradient(135deg, #1E7F3E 0%, #28a745 100%);border: none;border-radius: 8px;padding: 8px 25px;font-weight: 600;transition: all 0.3s ease;display: inline-flex;align-items: center;gap: 8px;">
                <i class="bi bi-arrow-left"></i> Voltar aos Eventos
            </a>
        </div>

    </div>
@endsection
