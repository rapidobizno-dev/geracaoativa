@extends('layouts.merge.site')

@section('content')
    <main class="main">



        <!-- Registration Section -->
        <section id="registration" class="registration section">
            <div class="page-title">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <div class="registration-wrapper">
                            <div class="registration-header text-center" data-aos="fade-up" data-aos-delay="200">
                                <h2>Formulário de Inscrição</h2>
                                <p>Preencha todos os campos obrigatórios e envie seus dados para participar.</p>
                            </div>

                            <div class="registration-form" data-aos="fade-up" data-aos-delay="300">
                                <form action="" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row gy-4">

                                        <div class="col-md-6">
                                            <input type="text" name="nome" class="form-control"
                                                placeholder="Nome Completo" required>
                                        </div>

                                        <div class="col-md-6">
                                            <input type="email" name="email" class="form-control" placeholder="Email"
                                                required>
                                        </div>

                                        <div class="col-md-6">
                                            <input type="tel" name="telefone" class="form-control"
                                                placeholder="Telefone" required>
                                        </div>




                                        <div class="col-12 text-center">
                                            <div class="gradient-wrapper">
                                                <button type="submit" class="btn-book">Enviar Inscrição</button>
                                            </div>
                                        </div>

                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            </div>
        </section><!-- /Registration Section -->

    </main>
@endsection
