<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <!-- ================= GERAL ================= -->
        <li class="nav-heading">Geral</li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('dash') }}">
                <i class="bi bi-columns-gap"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('site.home.index') }}">
                <i class="bi bi-globe"></i>
                <span>Site</span>
            </a>
        </li>

        <!-- ================= ESTRUTURA ================= -->
        <li class="nav-heading">Estrutura Organizacional</li>

        <!-- Cargos -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#posicao-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-briefcase"></i>
                <span>Cargos</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="posicao-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.positions.list') }}">
                        <i class="bi bi-circle"></i>
                        <span>Listar</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.positions.create') }}">
                        <i class="bi bi-circle"></i>
                        <span>Criar</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Equipe -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#team-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-people"></i>
                <span>Equipe</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="team-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.teams.list') }}">
                        <i class="bi bi-circle"></i>
                        <span>Listar</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.teams.create') }}">
                        <i class="bi bi-circle"></i>
                        <span>Criar</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- ================= CONTEÚDO ================= -->
        <li class="nav-heading">Gestão de Conteúdo</li>

        <!-- Eventos -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#eventos-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-calendar-event"></i>
                <span>Eventos</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="eventos-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.events.list') }}">
                        <i class="bi bi-circle"></i>
                        <span>Listar</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.events.create') }}">
                        <i class="bi bi-circle"></i>
                        <span>Criar</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.participants.list') }}">
                        <i class="bi bi-circle"></i>
                        <span>Inscrições</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Galeria -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#galeria-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-images"></i>
                <span>Galeria</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="galeria-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.galleries.list') }}">
                        <i class="bi bi-image"></i>
                        <span>Listar Imagens</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.galleries.create') }}">
                        <i class="bi bi-circle"></i>
                        <span>Adicionar Imagem</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/galeria/videos">
                        <i class="bi bi-camera-video"></i>
                        <span>Listar Vídeos</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/galeria/videos/create">
                        <i class="bi bi-circle"></i>
                        <span>Adicionar Vídeo</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Resenhas -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#resenhas-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-chat-left-text"></i>
                <span>Resenhas</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="resenhas-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="/admin/resenhas">
                        <i class="bi bi-circle"></i>
                        <span>Listar Resenhas</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/resenhas/create">
                        <i class="bi bi-circle"></i>
                        <span>Adicionar Resenha</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- ================= COMUNIDADE ================= -->
        <li class="nav-heading">Gestão da Comunidade</li>

        <!-- Voluntários -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#voluntarios-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-people"></i>
                <span>Voluntários</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="voluntarios-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="/admin/voluntarios">
                        <i class="bi bi-circle"></i>
                        <span>Listar</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/voluntarios/aprovacoes">
                        <i class="bi bi-circle"></i>
                        <span>Criar</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Doações -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#doacoes-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-cash-stack"></i>
                <span>Doações</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="doacoes-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="/admin/doacoes">
                        <i class="bi bi-circle"></i>
                        <span>Listar</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/doacoes/create">
                        <i class="bi bi-circle"></i>
                        <span>Criar</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- ================= RELATÓRIOS ================= -->
        <li class="nav-heading">Gestão de Relatórios</li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#relatorios-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-bar-chart"></i>
                <span>Relatórios</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="relatorios-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="/admin/relatorios/participacao">
                        <i class="bi bi-circle"></i>
                        <span>Participação</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/relatorios/arrecadacao">
                        <i class="bi bi-circle"></i>
                        <span>Arrecadação</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/relatorios/projetos">
                        <i class="bi bi-circle"></i>
                        <span>Projetos</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- ================= ADMINISTRAÇÃO ================= -->
        <li class="nav-heading">Gestão Administrativa</li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#usuarios-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-person-gear"></i>
                <span>Usuários</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="usuarios-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.users.list') }}">
                        <i class="bi bi-circle"></i>
                        <span>Listar</span>
                    </a>
                </li>
                
                    <li>
                        <a href="{{ route('register') }}">
                            <i class="bi bi-circle"></i>
                            <span>Cadastrar</span>
                        </a>
                    </li>

            </ul>
        </li>

    </ul>

</aside>
<!-- End Sidebar -->
