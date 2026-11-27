<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/funcs.php';

if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

// Exige permissão de Superuser
if ((int)($_SESSION['usuario']['superuser'] ?? 0) !== 1) {
    http_response_code(403);
    exit('Acesso negado: apenas administradores podem excluir usuários.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id              = (int)$_POST['id'];
    $idUsuarioLogado = (int)($_SESSION['usuario']['id'] ?? 0);

    // Impede auto-exclusão
    if ($id <= 0 || $id === $idUsuarioLogado) {
        header('Location: cadastro_usuarios.php?erro=operacao_invalida');
        exit;
    }

    if (deletaUsuario($id)) {
        header('Location: cadastro_usuarios.php?sucesso=apagado');
        exit;
    } else {
        header('Location: cadastro_usuarios.php?erro=1');
        exit;
    }
}

header('Location: cadastro_usuarios.php?erro=3');
exit;
