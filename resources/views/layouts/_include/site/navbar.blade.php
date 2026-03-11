  <header id="header" class="header fixed-top">

      <div class="topbar d-flex align-items-center topbar-custom">
          <div class="container d-flex justify-content-center justify-content-md-between">
              <div class="contact-info d-flex align-items-center">
                  <i class="bi bi-envelope d-flex align-items-center">
                      <a href="mailto:infogeracaoativa@gmail.com">infogeracaoativa@gmail.com</a>
                  </i>
                  <i class="bi bi-phone d-flex align-items-center ms-4">
                      <span>+244 921 696 169</span>
                  </i>
              </div>

              <div class="social-links d-none d-md-flex align-items-center">

                  <a href="#!" class="facebook"><i class="bi bi-facebook"></i></a>
                  <a href="#!" class="instagram"><i class="bi bi-instagram"></i></a>
                  <a href="https://www.linkedin.com/in/gera%C3%A7%C3%A3o-ativa-b10a683a0/" class="social-icon"
                      target="_blank" rel="noopener noreferrer">
                      <i class="bi bi-linkedin"></i>
                  </a>
              </div>
          </div>
      </div><!-- End Top Bar -->

      <div class="branding d-flex align-items-cente">

          <div class="container position-relative d-flex align-items-center justify-content-between">
              <a href="{{ route('site.home.index') }}" class="logo d-flex align-items-center">

                  <img src="{{ asset('site/assets/img/img/ga.png') }}" class="rounded-circle"
                    alt="Foto GA">

              </a>

              <nav id="navmenu" class="navmenu">
                  <ul>
                      <li><a href="{{ route('site.home.index') }}" class="active">Home</a></li>
                      <li><a href="{{ route('sobre') }}">Sobre</a></li>
                      <li><a href="{{ route('site.team.index') }}">Team</a></li>
                       <li><a href="">Projectos</a></li>
                      <li><a href="{{ route('site.event.index') }}">Eventos</a></li>
                      <li><a href="">Voluntários</a></li>
                      <li><a href="">Doações</a></li>



                      <li class="dropdown"><a href="#"><span>Multimédia</span> <i
                                  class="bi bi-chevron-down toggle-dropdown"></i></a>
                          <ul>
                              <li><a href="{{ route('imagens') }}">Galeria de Imagens</a></li>
                              <li><a href="{{ route('videos') }}">Galeria de Vídeos</a></li>

                          </ul>
                      </li>

                       <li><a href="">Testemunhos</a></li>

                      <li><a href="{{ route('contacte') }}">Contacte-nos</a></li>
                  </ul>
                  <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
              </nav>

          </div>

      </div>

  </header>
