@extends('layouts.merge.site')

@section('content')
    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="hero-content">
                            <div class="trust-badges mb-4" data-aos="fade-right" data-aos-delay="200">
                                <div class="badge-item">
                                    <i class="bi bi-heart-fill"></i>
                                    <span>Impacto Social</span>
                                </div>
                                <div class="badge-item">
                                    <i class="bi bi-people"></i>
                                    <span>Jovens Engajados</span>
                                </div>
                                <div class="badge-item">
                                    <i class="bi bi-star-fill"></i>
                                    <span>Projetos Reconhecidos</span>
                                </div>
                            </div>

                            <h1 data-aos="fade-right" data-aos-delay="300">
                                Transformando <span class="highlight">Comunidades</span> com Ação Juvenil
                            </h1>

                            <p class="hero-description" data-aos="fade-right" data-aos-delay="400">
                                A Geração Ativa mobiliza jovens para iniciativas sociais, culturais, educativas e
                                tecnológicas, criando
                                oportunidades, inspirando mudanças e fortalecendo o protagonismo juvenil em Angola.
                            </p>

                            <div class="hero-stats mb-4" data-aos="fade-right" data-aos-delay="500">
                                <div class="stat-item">
                                    <h3><span data-purecounter-start="0" data-purecounter-end="2"
                                            data-purecounter-duration="2" class="purecounter"></span>+</h3>
                                    <p>Projetos Realizados</p>
                                </div>
                                <div class="stat-item">
                                    <h3><span data-purecounter-start="0" data-purecounter-end="70"
                                            data-purecounter-duration="2" class="purecounter"></span>+</h3>
                                    <p>Jovens Engajados</p>
                                </div>
                                <div class="stat-item">
                                    <h3><span data-purecounter-start="0" data-purecounter-end="5"
                                            data-purecounter-duration="2" class="purecounter"></span>+</h3>
                                    <p>Parceiros e Instituições</p>
                                </div>
                            </div>

                            <div class="hero-actions" data-aos="fade-right" data-aos-delay="600">
                                <a href="#projects" class="btn btn-primary">Ver Projetos</a>
                                <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8" class="btn btn-outline glightbox">
                                    <i class="bi bi-play-circle me-2"></i>
                                    Veja Nossa História
                                </a>
                            </div>

                            <div class="emergency-contact" data-aos="fade-right" data-aos-delay="700">
                                <div class="emergency-icon">
                                    <i class="bi bi-telephone-fill"></i>
                                </div>
                                <div class="emergency-info">
                                    <small>Contacte-nos</small>
                                    <strong>+244 921 696 169</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="hero-visual" data-aos="fade-left" data-aos-delay="400">
                            <div class="main-image">
                                <img src="{{ asset('site/assets/img/img/people.jpeg') }}" alt="Modern Healthcare Facility"
                                    class="img-fluid">


                            </div>
                            <div class="background-elements">
                                <div class="element element-1"></div>
                                <div class="element element-2"></div>
                                <div class="element element-3"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </section><!-- /Hero Section -->

        <!-- Home About Section -->
        <section id="home-about" class="home-about section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right" data-aos-delay="200">
                        <div class="about-content">
                            <h2 class="section-heading">Transformando Comunidades com Ação Juvenil</h2>
                            <p class="lead-text">
                                Ao longo deste primeiro ano, a <strong>Geração Ativa</strong> mobilizou jovens para
                                iniciativas sociais, culturais, educativas e tecnológicas, fortalecendo comunidades e
                                inspirando mudanças positivas.
                            </p>

                            <p>
                                Nossa equipe de jovens líderes e voluntários trabalha em conjunto para desenvolver projetos
                                que atendam às necessidades reais da sociedade. Desde ações de voluntariado e campanhas
                                educativas até programas de capacitação e inovação, promovemos inclusão, solidariedade e
                                protagonismo juvenil.
                            </p>

                            <div class="stats-grid">
                                <div class="stat-item">
                                    <div class="stat-number purecounter" data-purecounter-start="0" data-purecounter-end="2"
                                        data-purecounter-duration="1"></div>
                                    <div class="stat-label">Projetos Realizados</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number purecounter" data-purecounter-start="0"
                                        data-purecounter-end="70" data-purecounter-duration="1"></div>
                                    <div class="stat-label">Jovens Engajados</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number purecounter" data-purecounter-start="0" data-purecounter-end="5"
                                        data-purecounter-duration="1"></div>
                                    <div class="stat-label">Parceiros e Instituições</div>
                                </div>
                            </div>

                            <div class="cta-section">
                                <a href="about.html" class="btn-primary">Conheça Mais Sobre Nós</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                        <div class="about-visual">
                            <div class="main-image">
                                <img src="assets/img/social/geracaoativa-hero.webp" alt="Ações Sociais da Geração Ativa"
                                    class="img-fluid">
                            </div>
                            <div class="floating-card">
                                <div class="card-content">
                                    <div class="icon">
                                        <i class="bi bi-people-fill"></i>
                                    </div>
                                    <div class="card-text">
                                        <h4>Jovens Protagonistas</h4>
                                        <p>Engajamento e liderança em cada ação social</p>
                                    </div>
                                </div>
                            </div>
                            <div class="experience-badge">
                                <div class="badge-content">
                                    <span class="years">1</span>
                                    <span class="text">Ano de Impacto Social</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </section><!-- /Home About Section -->

        <!-- Featured Initiatives Section -->
        <section id="featured-departments" class="featured-departments section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Área Institucional</h2>
                <p>Conheça a missão, visão, valores e principais workshops da Geração Ativa</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row g-5">

                    <!-- Mission -->
                    <div class="col-lg-4" data-aos="fade-up" id="mission" data-aos-delay="100">
                        <div class="department-highlight">
                            <div class="highlight-icon">
                                <i class="bi bi-bullseye"></i>
                            </div>
                            <h4>Missão</h4>
                            <p>Promover o protagonismo juvenil através de iniciativas sociais, culturais e educativas,
                                incentivando a consciência cidadã, a inovação e a solidariedade.</p>
                            <ul class="highlight-list">
                                <li>Protagonismo Juvenil</li>
                                <li>Iniciativas Sociais</li>
                                <li>Conscientização e Solidariedade</li>
                            </ul>
                            <a href="#about" class="highlight-cta">Saiba Mais</a>
                        </div>
                    </div>

                    <!-- Vision -->
                    <div class="col-lg-4" data-aos="fade-up" id="vision" data-aos-delay="200">
                        <div class="department-highlight">
                            <div class="highlight-icon">
                                <i class="bi bi-binoculars"></i>
                            </div>
                            <h4>Visão</h4>
                            <p>Ser referência nacional e internacional como movimento juvenil que gera impacto positivo,
                                formando jovens líderes comprometidos com a transformação social.</p>
                            <ul class="highlight-list">
                                <li>Impacto Social</li>
                                <li>Formação de Líderes</li>
                                <li>Transformação Comunitária</li>
                            </ul>
                            <a href="#about" class="highlight-cta">Saiba Mais</a>
                        </div>
                    </div>

                    <!-- Values -->
                    <div class="col-lg-4" data-aos="fade-up" id="values" data-aos-delay="300">
                        <div class="department-highlight">
                            <div class="highlight-icon">
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <h4>Valores</h4>
                            <p>Ação, Solidariedade, Inovação, Inclusão e Responsabilidade Social guiam todas as iniciativas
                                da Geração Ativa.</p>
                            <ul class="highlight-list">
                                <li>Ação e Inovação</li>
                                <li>Inclusão e Solidariedade</li>
                                <li>Responsabilidade Social</li>
                            </ul>
                            <a href="#about" class="highlight-cta">Saiba Mais</a>
                        </div>
                    </div>
                </div>

            </div>
        </section><!-- /Featured Initiatives Section -->

        <!-- Áreas de Atuação Carousel Section -->
        <section id="areas-atuacao" class="areas-atuacao section py-5">
            <div class="container section-title" data-aos="fade-up">
                <h2>Áreas de Atuação</h2>
                <p>Conheça os principais workshops e iniciativas da Geração Ativa, voltados para saúde, bem-estar e impacto
                    comunitário.</p>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <!-- Bootstrap Carousel -->
                <div id="atuacaoCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">

                        <!-- Slide 1 -->
                        <div class="carousel-item active">
                            <div class="row justify-content-center">
                                <!-- Saúde e Bem-Estar -->
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="area-card p-4 h-100 text-center shadow-sm rounded">
                                        <div class="area-icon mb-3">
                                            <i class="bi bi-heart-pulse fs-1 text-primary"></i>
                                        </div>
                                        <h4>Saúde e Bem-Estar</h4>
                                        <p>Workshops sobre prevenção de doenças, HIV/SIDA, saúde mental e hábitos saudáveis.
                                        </p>
                                        <ul class="list-unstyled text-start">
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Prevenção e
                                                Conscientização</li>
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Suporte Emocional</li>
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Promoção de Hábitos
                                                Saudáveis</li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- Nutrição -->
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="area-card p-4 h-100 text-center shadow-sm rounded">
                                        <div class="area-icon mb-3">
                                            <i class="bi bi-apple fs-1 text-warning"></i>
                                        </div>
                                        <h4>Nutrição e Hábitos Saudáveis</h4>
                                        <p>Alimentação equilibrada e práticas de saúde que incentivam qualidade de vida.</p>
                                        <ul class="list-unstyled text-start">
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Alimentação Balanceada
                                            </li>
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Atividades Físicas</li>
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Educação em Saúde</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Slide 2 -->
                        <div class="carousel-item">
                            <div class="row justify-content-center">
                                <!-- Voluntariado -->
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="area-card p-4 h-100 text-center shadow-sm rounded">
                                        <div class="area-icon mb-3">
                                            <i class="bi bi-people-fill fs-1 text-info"></i>
                                        </div>
                                        <h4>Voluntariado e Impacto Comunitário</h4>
                                        <p>Projetos sociais promovendo solidariedade e participação ativa dos jovens.</p>
                                        <ul class="list-unstyled text-start">
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Campanhas Comunitárias
                                            </li>
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Inclusão e Cidadania
                                            </li>
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Doações e Apoio Social
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- Cultura e Artes -->
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="area-card p-4 h-100 text-center shadow-sm rounded">
                                        <div class="area-icon mb-3">
                                            <i class="bi bi-music-note-beamed fs-1 text-danger"></i>
                                        </div>
                                        <h4>Cultura e Artes</h4>
                                        <p>Atividades culturais e artísticas que incentivam criatividade e expressão dos
                                            jovens.</p>
                                        <ul class="list-unstyled text-start">
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Música e Dança</li>
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Teatro e Poesia</li>
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Festivais e
                                                Apresentações</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Slide 3 -->
                        <div class="carousel-item">
                            <div class="row justify-content-center">
                                <!-- Workshops HIV/SIDA -->
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="area-card p-4 h-100 text-center shadow-sm rounded">
                                        <div class="area-icon mb-3">
                                            <i class="bi bi-virus fs-1 text-success"></i>
                                        </div>
                                        <h4>Workshops HIV/SIDA</h4>
                                        <p>Educação sobre HIV/SIDA, estigma e discriminação, fortalecendo prevenção e
                                            inclusão social.</p>
                                        <ul class="list-unstyled text-start">
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Prevenção e
                                                Conscientização</li>
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Suporte a Pessoas
                                                Atingidas</li>
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Inclusão Social</li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- Workshops Bem-Estar -->
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="area-card p-4 h-100 text-center shadow-sm rounded">
                                        <div class="area-icon mb-3">
                                            <i class="bi bi-person-heart fs-1 text-purple"></i>
                                        </div>
                                        <h4>Workshops de Bem-Estar</h4>
                                        <p>Atividades de apoio à saúde mental, redução de stress e promoção de hábitos
                                            saudáveis.</p>
                                        <ul class="list-unstyled text-start">
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Atividades de
                                                Conscientização</li>
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Suporte Emocional</li>
                                            <li><i class="bi bi-check-circle-fill text-success"></i>Promoção de Hábitos
                                                Saudáveis</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Carousel Controls -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#atuacaoCarousel"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#atuacaoCarousel"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Próximo</span>
                    </button>

                </div>
            </div>
        </section>
        <!-- Áreas de Atuação / Workshops -->
        <section id="featured-services" class="featured-services section py-5">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Principais Atividades</h2>
                <p>Conheça as iniciativas da Geração Ativa voltadas para saúde, bem-estar e impacto social nas comunidades.
                </p>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row g-0">

                    <!-- Main Featured Activity -->
                    <div class="col-lg-8" data-aos="fade-right" data-aos-delay="200">
                        <div class="featured-service-main">
                            <div class="service-image-wrapper">
                                <img src="{{ asset('site/assets/img/img/hiv.avif') }}" alt="Workshops HIV/SIDA"
                                    class="img-fluid" loading="lazy">
                                <div class="service-overlay">
                                    <div class="service-badge">
                                        <i class="bi bi-heart-fill"></i>
                                        <span>Prevenção e Conscientização</span>
                                    </div>
                                </div>
                            </div>
                            <div class="service-details">
                                <h2>Workshops HIV/SIDA</h2>
                                <p>Oferecemos educação sobre HIV/SIDA, combate ao estigma e à discriminação, e fortalecemos
                                    a inclusão social.</p>
                                <a href="#projects" class="main-cta">Saiba Mais</a>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar Activities -->
                    <div class="col-lg-4" data-aos="fade-left" data-aos-delay="300">
                        <div class="services-sidebar">

                            <div class="service-item" data-aos="fade-up" data-aos-delay="400">
                                <div class="service-icon-wrapper">
                                    <i class="bi bi-person-heart"></i>
                                </div>
                                <div class="service-info">
                                    <h4>Workshops de Bem-Estar</h4>
                                    <p>Atividades que promovem saúde mental, redução de stress e hábitos saudáveis na
                                        comunidade.</p>
                                    <a href="#projects" class="service-link">Saiba Mais</a>
                                </div>
                            </div>

                            <div class="service-item" data-aos="fade-up" data-aos-delay="500">
                                <div class="service-icon-wrapper">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                                <div class="service-info">
                                    <h4>Voluntariado e Impacto Comunitário</h4>
                                    <p>Projetos sociais e campanhas comunitárias que incentivam solidariedade e cidadania
                                        ativa.</p>
                                    <a href="#projects" class="service-link">Saiba Mais</a>
                                </div>
                            </div>

                            <div class="service-item" data-aos="fade-up" data-aos-delay="600">
                                <div class="service-icon-wrapper">
                                    <i class="bi bi-apple"></i>
                                </div>
                                <div class="service-info">
                                    <h4>Nutrição e Hábitos Saudáveis</h4>
                                    <p>Oficinas de alimentação balanceada e incentivo à prática de atividades físicas para
                                        qualidade de vida.</p>
                                    <a href="#projects" class="service-link">Saiba Mais</a>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>



            </div>

        </section>

        <!-- Nossa Equipa / Carrossel -->
        <section id="team" class="team section py-5">
            <div class="container" data-aos="fade-up">
                <!-- Section Title -->
                <div class="section-title text-center">
                    <h2>Conheça a Nossa Equipa</h2>
                    <p>Profissionais dedicados que tornam a Geração Ativa possível</p>
                </div>

                <!-- Carousel -->
                <div id="teamCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">

                        <!-- Slide 1 -->
                        <div class="carousel-item active">
                            <div class="row justify-content-center text-center">
                                <div class="col-lg-3 col-md-4 col-6">
                                    <div class="team-member">
                                        <img src="{{ asset('site/assets/img/img/gezilania.jpg') }}"
                                            class="img-fluid rounded-circle mb-3"
                                            alt="Gezilania da Conceição dos Santos António">
                                        <h5>Gezilania da Conceição dos Santos António</h5>
                                        <span>Presidente</span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-6">
                                    <div class="team-member">
                                        <img src="{{ asset('site/assets/img/img/gezilania.jpg') }}"
                                            class="img-fluid rounded-circle mb-3" alt="Antonia Lourenço Baptista David">
                                        <h5>Antonia Lourenço Baptista David</h5>
                                        <span>Secretaria</span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-6">
                                    <div class="team-member">
                                        <img src="{{ asset('site/assets/img/img/gezilania.jpg') }}"
                                            class="img-fluid rounded-circle mb-3"
                                            alt="Priscila Franceline Agostinho Sebastião">
                                        <h5>Priscila Franceline Agostinho Sebastião</h5>
                                        <span>Vice-Presidente</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Slide 2 -->
                        <div class="carousel-item">
                            <div class="row justify-content-center text-center">
                                <div class="col-lg-3 col-md-4 col-6">
                                    <div class="team-member">
                                        <img src="{{ asset('site/assets/img/img/gezilania.jpg') }}"
                                            class="img-fluid rounded-circle mb-3"
                                            alt="Cleide da Conceição António Francisco">
                                        <h5>Cleide da Conceição António Francisco</h5>
                                        <span>Membro da Equipa</span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-6">
                                    <div class="team-member">
                                        <img src="{{ asset('site/assets/img/img/gezilania.jpg') }}"
                                            class="img-fluid rounded-circle mb-3" alt="Joice Osvalda Bartolomeu">
                                        <h5>Joice Osvalda Bartolomeu</h5>
                                        <span>Membro da Equipa</span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-6">
                                    <div class="team-member">
                                        <img src="{{ asset('site/assets/img/img/gezilania.jpg') }}"
                                            class="img-fluid rounded-circle mb-3"
                                            alt="Malvânia Denize dos Santos António Miguel">
                                        <h5>Malvânia Denize dos Santos António Miguel</h5>
                                        <span>Tesoureira</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Slide 3 -->
                        <div class="carousel-item">
                            <div class="row justify-content-center text-center">
                                <div class="col-lg-3 col-md-4 col-6">
                                    <div class="team-member">
                                        <img src="{{ asset('site/assets/img/img/gezilania.jpg') }}"
                                            class="img-fluid rounded-circle mb-3" alt="Rui José Pedro Cadete">
                                        <h5>Rui José Pedro Cadete</h5>
                                        <span>Vogal</span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-6">
                                    <div class="team-member">
                                        <img src="{{ asset('site/assets/img/img/gezilania.jpg') }}"
                                            class="img-fluid rounded-circle mb-3" alt="Daniela Walesca Manuel Paulo">
                                        <h5>Daniela Walesca Manuel Paulo</h5>
                                        <span>Vogal</span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-6">
                                    <div class="team-member">
                                        <img src="{{ asset('site/assets/img/img/gezilania.jpg') }}"
                                            class="img-fluid rounded-circle mb-3"
                                            alt="Jeovani Claúdio dos Santos António">
                                        <h5>Jeovani Claúdio dos Santos António</h5>
                                        <span>Presidente do Conselho Fiscal</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Controls -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#teamCarousel"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#teamCarousel"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Próximo</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- Call To Action Section -->
        <section id="call-to-action" class="call-to-action section light-background">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="hero-content">
                    <div class="row align-items-center">

                        <div class="col-lg-6">
                            <div class="content-wrapper" data-aos="fade-up" data-aos-delay="200">
                                <h1>Participe nas Iniciativas da Geração Ativa</h1>
                                <p>Junte-se aos nossos workshops de saúde, bem-estar e inclusão social. Faça a diferença na
                                    sua
                                    comunidade e fortaleça hábitos saudáveis e solidários.</p>

                                <div class="cta-wrapper">
                                    <a href="{{ route('inscricao') }}" class="primary-cta">
                                        <span>Inscreva-se Agora</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                    <a href="#projects" class="secondary-cta">
                                        <span>Conheça Nossas Iniciativas</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="image-container" data-aos="fade-left" data-aos-delay="300">
                                <img src="assets/img/social/community-cta.jpg" alt="Participe na Geração Ativa"
                                    class="img-fluid rounded">
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Destaques -->
                <div class="features-section">
                    <div class="row g-0">

                        <div class="col-lg-4">
                            <div class="feature-block" data-aos="fade-up" data-aos-delay="200">
                                <div class="feature-icon">
                                    <i class="bi bi-heart-fill"></i>
                                </div>
                                <h3>Workshops de Saúde</h3>
                                <p>Educação e conscientização sobre HIV/SIDA, saúde mental e hábitos saudáveis para jovens e
                                    comunidade.</p>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="feature-block" data-aos="fade-up" data-aos-delay="300">
                                <div class="feature-icon">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                                <h3>Voluntariado e Impacto</h3>
                                <p>Projetos sociais em comunidades vulneráveis, promovendo solidariedade, inclusão e
                                    participação ativa.</p>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="feature-block" data-aos="fade-up" data-aos-delay="400">
                                <div class="feature-icon">
                                    <i class="bi bi-music-note-beamed"></i>
                                </div>
                                <h3>Cultura e Criatividade</h3>
                                <p>Atividades culturais e artísticas que incentivam a expressão, criatividade e integração
                                    social.</p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Contato / Call -->
                <div class="contact-block mt-5">
                    <div class="row">

                        <div class="col-lg-8">
                            <div class="contact-content" data-aos="fade-up" data-aos-delay="200">
                                <h2>Quer Participar ou Saber Mais?</h2>
                                <p>Entre em contacto com a nossa equipa para informações sobre inscrições, workshops e
                                    eventos da Geração Ativa.</p>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="contact-actions" data-aos="fade-up" data-aos-delay="300">
                                <a href="tel:+244921696169" class="emergency-call">
                                    <i class="bi bi-telephone"></i>
                                    <span>(+244) 921-696-169</span>
                                </a>
                                <a href="contact.html" class="contact-link">Contacte-nos</a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </section>

    </main>
@endsection
