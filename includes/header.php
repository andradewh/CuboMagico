<?php
// ARQUIVO: header.php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verifica se há usuário logado
$usuario_logado = isset($_SESSION['usuario']) && !empty($_SESSION['usuario']);

// Pega o valor de superuser (0 = comum, 1 = master)
$is_superuser = $usuario_logado ? (int)($_SESSION['usuario']['superuser'] ?? 0) : 0;

?>

<nav class="navbar navbar-expand-lg navbar-wca" style="background-color: #DEDEDE !important; border-bottom: 1px solid #c0c0c0;">
    <a class="navbar-brand" href="../public/index.php">
        <a class="navbar-brand" href="../public/index.php">
            <!-- Substitua o <i> pela tag <img> ajustando o caminho, largura e altura -->
            <img src="/cubo/CuboMagico/assets/img/cube.png" alt="Ícone" style="width: 24px; height: 24px; object-fit: contain;" class="mr-2"> 
            Smart Cubing
        </a>
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mr-auto">

            <?php if ($is_superuser): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="escolasDropdown" role="button" data-toggle="dropdown"
                       aria-haspopup="true" aria-expanded="false">
                       <i class="fa-solid fa-school"></i> Instituições de Ensino
                    </a>
                    <div class="dropdown-menu" aria-labelledby="escolasDropdown">
                        <a class="dropdown-item" href="../public/lista_escolas.php"><i class="fa-solid fa-list"></i> Listar Instituições de Ensino</a>
                    </div>
                </li>
            <?php endif; ?>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="alunosDropdown" role="button" data-toggle="dropdown"
                   aria-haspopup="true" aria-expanded="false">
                   <i class="fa-solid fa-user"></i> Competidores
                </a>
                <div class="dropdown-menu" aria-labelledby="alunosDropdown">
                    <?php if ($is_superuser): ?>
                        <a class="dropdown-item" href="../public/cadastro_alunos.php"><i class="fa-solid fa-user-plus"></i> Cadastrar Competidores</a>
                    <?php endif; ?>
                    <a class="dropdown-item" href="../public/lista_alunos.php"><i class="fa-solid fa-users"></i> Listar Competidores</a>
                </div>
            </li>

            <?php if ($is_superuser): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="modalidadesDropdown" role="button" data-toggle="dropdown"
                       aria-haspopup="true" aria-expanded="false">
                       <i class="fa-solid fa-puzzle-piece"></i> Modalidades
                    </a>
                    <div class="dropdown-menu" aria-labelledby="modalidadesDropdown">
                        <a class="dropdown-item" href="../public/lista_modalidades.php"><i class="fa-solid fa-list-check"></i> Listar Modalidades</a>
                    </div>
                </li>
            <?php endif; ?>
            
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="competicaoDropdown" role="button" data-toggle="dropdown"
                   aria-haspopup="true" aria-expanded="false">
                   <i class="fa-solid fa-trophy"></i> Competição
                </a>
                <div class="dropdown-menu" aria-labelledby="competicaoDropdown">
                    <a class="dropdown-item" href="../public/edicao_alunos_modalidades.php"><i class="fa-solid fa-link"></i> Vincular Competidores/Modalidades</a>
                    <a class="dropdown-item" href="../public/edicao_alunos_modalidades_resultados.php"><i class="fa-solid fa-stopwatch"></i> Inserir Resultados</a>
                    <a class="dropdown-item" href="../public/lista_resultados.php"><i class="fa-solid fa-medal"></i> Resultados</a>
                </div>
            </li>

            <?php if ($is_superuser): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="dashDropdown" role="button" data-toggle="dropdown"
                       aria-haspopup="true" aria-expanded="false">
                       <i class="fa-solid fa-chart-pie"></i> Análise de dados
                    </a>
                    <div class="dropdown-menu" aria-labelledby="dashDropdown">
                        <a class="dropdown-item" href="../public/dash.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                        <a class="dropdown-item" href="../public/relatorio_pendencias.php"><i class="fa-solid fa-chart-line"></i> Auditoria</a>
                    </div>
                </li>
            <?php endif; ?>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="administracaoDropdown" role="button" data-toggle="dropdown"
                   aria-haspopup="true" aria-expanded="false">
                   <i class="fa-solid fa-users-gear"></i> Administração
                </a>
                <div class="dropdown-menu" aria-labelledby="administracaoDropdown">
                    <a class="dropdown-item" href="cadastro_usuarios.php"><i class="fa-solid fa-user-shield"></i> Usuários</a>
                    <a class="dropdown-item" href="cadastro_eventos.php"><i class="fa-solid fa-calendar-days"></i> Eventos</a>
                    <a class="dropdown-item" href="impressao_sumulas.php"><i class="fa-solid fa-print   "></i> Impressão Súmulas</a>
                </div>
            </li>
        </ul>
    </div>

    <div class="d-flex">
        <?php if ($usuario_logado): ?>
            <span class="navbar-text text-dark mr-3 d-none d-lg-block">
                Bem-vindo <b><?php echo obterNomeDoBancoDeDados($_SESSION['usuario']); ?></b>
            </span>
            <form class="form-inline" method="post" action="logout.php">
                <button class="btn btn-outline-dark my-2 my-sm-0" type="submit">
                   <i class="fa-solid fa-right-from-bracket"></i> Sair
                </button>
            </form>
        <?php else: ?>
            <a class="btn btn-outline-dark my-2 my-sm-0" href="login.php">
                <i class="fa-solid fa-sign-in-alt"></i> Login
            </a>
        <?php endif; ?>
    </div>
</nav>