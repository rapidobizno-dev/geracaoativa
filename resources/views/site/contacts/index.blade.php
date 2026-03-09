@extends('layouts.merge.site')

@section('content')
    <main class="main">
        <!-- Contacte-nos -->
       <section id="contact" class="contact section" style="padding-top:120px;">

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row g-5">

                    <!-- Informações -->
                    <div class="col-lg-5">
                        <div class="contact-info-wrapper">

                            <div class="contact-info-item" data-aos="fade-up" data-aos-delay="100">
                                <div class="info-icon">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <div class="info-content">
                                    <h3>Endereço</h3>
                                    <p>Luanda, Angola</p>
                                </div>
                            </div>

                            <div class="contact-info-item" data-aos="fade-up" data-aos-delay="200">
                                <div class="info-icon">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <div class="info-content">
                                    <h3>Email</h3>
                                    <p>infogeracaoativa@gmail.com</p>
                                </div>
                            </div>

                            <div class="contact-info-item" data-aos="fade-up" data-aos-delay="300">
                                <div class="info-icon">
                                    <i class="bi bi-telephone"></i>
                                </div>
                                <div class="info-content">
                                    <h3>Telefone</h3>
                                    <p>+244 921 696 169</p>
                                </div>
                            </div>

                            <div class="contact-info-item" data-aos="fade-up" data-aos-delay="400">
                                <div class="info-icon">
                                    <i class="bi bi-clock"></i>
                                </div>
                                <div class="info-content">
                                    <h3>Horário</h3>
                                    <p>Segunda – Sexta</p>
                                    <p>08:00 – 16:00</p>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Formulário -->
                    <div class="col-lg-7">
                        <div class="contact-form-card" data-aos="fade-up" data-aos-delay="200">

                            <h2>Envie-nos uma Mensagem</h2>

                            <p class="mb-4">
                                Tem alguma dúvida ou gostaria de colaborar com a Geração Ativa?
                                Envie-nos uma mensagem e responderemos o mais breve possível.
                            </p>

                            <form action="#" method="post">

                                <div class="row g-4">

                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="name" placeholder="Seu Nome"
                                            required>
                                    </div>

                                    <div class="col-md-6">
                                        <input type="email" class="form-control" name="email" placeholder="Seu Email"
                                            required>
                                    </div>

                                    <div class="col-12">
                                        <input type="text" class="form-control" name="subject" placeholder="Assunto"
                                            required>
                                    </div>

                                    <div class="col-12">
                                        <textarea class="form-control" name="message" rows="6" placeholder="Escreva sua mensagem..." required></textarea>
                                    </div>

                                    <div class="col-12">
                                        <button type="submit" class="btn btn-submit">
                                            Enviar Mensagem
                                        </button>
                                    </div>

                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>

            <!-- Mapa -->
            <div class="container-fluid map-container" data-aos="fade-up" data-aos-delay="200">

                <iframe src="https://maps.google.com/maps?q=luanda%20angola&t=&z=13&ie=UTF8&iwloc=&output=embed"
                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>

            </div>

        </section>
    @endsection
