@extends('layouts.merge.dash')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Detalhes do Formador</h3>
                    <p class="text-subtitle text-muted">Informações detalhadas do perfil de <b>{{ $user->name }}</b></p>
                </div>

                <div class="col-12 col-md-6 order-md-2 order-first">
                    <div class="float-start float-lg-end">
                        <a href="{{ route('admin.users.list') }}" class="btn btn-secondary ms-2">
                            <i class="bi bi-arrow-left"></i> Voltar à Lista
                        </a>

                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary ms-2">
                            <i class="bi bi-pencil-square"></i> Editar Dados
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="row">
                <!-- Alterado de col-lg-8 para col-lg-12 para ocupar a largura total -->
                <div class="col-12 col-lg-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h4 class="card-title">Informações Pessoais</h4>
                        </div>
                        <div class="card-body mt-4">

                            <!-- Nome Completo -->
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <h6 class="fw-bold">
                                        <i class="bi bi-person me-2 text-primary"></i>Nome Completo
                                    </h6>
                                </div>
                                <div class="col-md-9 text-muted">
                                    {{ $user->name ?? 'Nome não registado' }}
                                </div>
                            </div>

                            <!-- E-mail -->
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <h6 class="fw-bold"><i class="bi bi-envelope me-2 text-primary"></i>E-mail</h6>
                                </div>
                                <div class="col-md-9 text-muted">
                                    {{ $user->email ?? 'N/A' }}
                                </div>
                            </div>

                            <!-- funcao -->
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <h6 class="fw-bold"><i class="bi bi-telephone me-2 text-primary"></i>Função</h6>
                                </div>
                                <div class="col-md-9 text-muted">
                                    {{ $user->role ?? 'N/A' }}
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
