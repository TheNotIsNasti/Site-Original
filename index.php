<?php
session_start();
include 'cabecalho.php';
$pagina_atual = 'home';
?>

<link rel="stylesheet" href="index.css">

<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Health Wave</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <!-- MENU ESQUERDO -->
            <ul class="navbar-nav me-auto ms-3">
                <li class="nav-item"><a class="nav-link" href="index.php">Início</a></li>

                <!-- Consultas -->
                <li class="nav-item">
                    <?php
                    if (isset($_SESSION['id_login_tipo']) && $_SESSION['id_login_tipo'] == 4) {
                                                echo '<a class="nav-link" href="consultas_org.php">Consultas</a>';
                    } else {
                        echo '<a class="nav-link" href="consultas.php">Consultas</a>';
                    }
                    ?>
                </li>

                <li class="nav-item"><a class="nav-link" href="sintomas.php">Sintomas</a></li>
                <li class="nav-item"><a class="nav-link" href="sobrenos.php">Sobre Nós</a></li>
                <li class="nav-item"><a class="nav-link" href="contato.php">Contato</a></li>
                <li class="nav-item"><a class="nav-link" href="sabermais.php">Saber Mais</a></li>

                <!-- Menu exclusivo -->
                <?php
                // Menu para administradores
                if (isset($_SESSION['id_login_tipo']) && $_SESSION['id_login_tipo'] == 3) {
                    echo '<li class="nav-item"><a class="nav-link" href="admin_home.php">Administração</a></li>';
                }

                // Menu para organizações
                if (isset($_SESSION['id_login_tipo']) && $_SESSION['id_login_tipo'] == 4) {
                    echo '<li class="nav-item"><a class="nav-link" href="org_home.php">Organização</a></li>';
                }
                ?>
            </ul>

            <!-- MENU DIREITO -->
            <ul class="navbar-nav ms-auto">
                <?php 
                // Verifica se o usuário está logado
                if (isset($_SESSION['logado']) && $_SESSION['logado'] === true): 
                ?>
                    <!-- Menu para usuários logados -->
                    <li class="nav-item">
                        <a class="btn btn-primary" href="perfil.php">Perfil</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-secondary" href="logout.php">Sair</a>
                    </li>
                <?php else: ?>
                    <!-- Menu para visitantes -->
                    <li class="nav-item me-2">
                        <a class="btn btn-outline-light" href="entrar.php">Entrar</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light" href="cadastrar.php">Cadastrar</a>
                    </li>
                <?php endif; ?>
            </ul>

        </div>
    </div>
</nav>

<!-- HERO -->
<header class="hero text-center">
    <div class="container">
        <h1>Organize sua Saúde com Facilidade</h1>
        <p>Gerencie consultas, unidades de saúde, calendários e muito mais em um único lugar.</p>
    </div>
</header>

<!-- FEATURES -->
<section class="features container my-5">
    <div class="row g-4">

        <div class="col-md-4">
            <div class="feature-card">
                <i class="fa-solid fa-hospital"></i>
                <h3>Unidades de Saúde</h3>
                <p>Informações claras, localização e horários das unidades mais próximas.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <i class="fa-solid fa-calendar-check"></i>
                <h3>Agendamentos</h3>
                <p>Gerencie seus horários com rapidez, praticidade e organização.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <i class="fa-solid fa-file-medical"></i>
                <h3>Consultas</h3>
                <p>Acompanhe seus atendimentos e informações importantes de saúde.</p>
            </div>
        </div>

    </div>
</section>

<?php include 'rodape.php'; ?>
