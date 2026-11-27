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
    exit('Acesso negado: apenas administradores podem desvincular eventos.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $idUsuario = (int)$_POST['id'];

    if ($idUsuario <= 0) {
        header('Location: cadastro_usuarios.php?erro=id_invalido');
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE usuarios SET id_evento = NULL WHERE id = :id");
        $stmt->execute([':id' => $idUsuario]);

        header('Location: cadastro_usuarios.php?sucesso=desvinculado');
        exit;
    } catch (PDOException $e) {
        error_log("Erro ao desvincular usuário: " . $e->getMessage());
        header('Location: cadastro_usuarios.php?erro=db');
        exit;
    }
}

header('Location: cadastro_usuarios.php');
exit;
