@extends('layouts.merge.site')

@section('content')
<main class="main">
    <section id="team" class="team section" style="padding-top:120px;">
        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="section-title text-center mb-5">
                <h2>Nossa Equipa</h2>
                <p>Conheça os membros que fazem parte da liderança da Associação Geração Ativa.</p>
            </div>

            <div class="row gy-4">
                @forelse ($team as $item)
                    <div class="col-lg-3 col-md-6">
                        <div class="doctor-card">
                            <div class="doctor-image">
                                {{-- CAMINHO CORRIGIDO: de 'storage/' para 'img/teams/' --}}
                                <img src="{{ ($item->photo && file_exists(public_path('img/teams/' . $item->photo))) 
                                    ? asset('img/teams/' . $item->photo) 
                                    : asset('site/assets/img/default-user.jpg') }}" 
                                     class="img-fluid" 
                                     alt="{{ $item->name }}"
                                     style="height: 350px; width: 100%; object-fit: cover;">
                            </div>
                            <div class="doctor-content text-center">
                                <h4>{{ $item->name }}</h4>
                                {{-- Acede ao nome da posição através da relação --}}
                                <span class="specialty">{{ $item->position->name ?? 'Membro' }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <div class="alert alert-info">Nenhum membro da equipa registado no momento.</div>
                    </div>
                @endforelse
            </div>

        </div>
    </section>
</main>
@endsection
