<?php
// ARQUIVO: public/processa_edicao_usuario.php
session_start();

require_once '../includes/db_connection.php';
require_once '../includes/funcs.php';

if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastro_usuarios.php?erro=3');
    exit;
}

$idUsuarioLogado = (int)($_SESSION['usuario']['id'] ?? 0);
$isSuperuser     = (int)($_SESSION['usuario']['superuser'] ?? 0);

$id       = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$nome     = trim($_POST['nome'] ?? '');
$email    = trim($_POST['email'] ?? '');
$idEvento = filter_var($_POST['id_evento'] ?? null, FILTER_VALIDATE_INT);

// Controle de permissão: só pode editar se for Superuser OU o próprio usuário
if (!$id || $id <= 0 || ($isSuperuser !== 1 && $id !== $idUsuarioLogado)) {
    http_response_code(403);
    exit('Acesso negado: você só pode editar o seu próprio perfil.');
}

if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: cadastro_usuarios.php?erro=dados_invalidos');
    exit;
}

if (!$idEvento || $idEvento <= 0) {
    header('Location: cadastro_usuarios.php?erro=evento_invalido');
    exit;
}

// Verifica se o evento existe (aceita inativo apenas se já for o vínculo atual do usuário)
$stmtAtual = $pdo->prepare("SELECT id_evento FROM usuarios WHERE id = :id LIMIT 1");
$stmtAtual->execute([':id' => $id]);
$eventoAtualUsuario = (int)$stmtAtual->fetchColumn();

// Se não for superuser, impede que ele troque o próprio evento
if ($isSuperuser !== 1 && $idEvento !== $eventoAtualUsuario) {
    http_response_code(403);
    exit('Apenas administradores podem alterar o evento vinculado.');
}

$stmtEvento = $pdo->prepare("SELECT id FROM eventos WHERE id = :id_evento AND (status = 1 OR id = :evento_atual) LIMIT 1");
$stmtEvento->execute([
    ':id_evento'    => $idEvento,
    ':evento_atual' => $eventoAtualUsuario
]);

if (!$stmtEvento->fetchColumn()) {
    header('Location: cadastro_usuarios.php?erro=evento_inativo_ou_inexistente');
    exit;
}

// Validação da nova senha
$novaSenha          = $_POST['nova_senha'] ?? '';
$confirmaSenha      = $_POST['confirma_senha'] ?? '';
$senhaParaAtualizar = null;

if ($novaSenha !== '') {
    if ($novaSenha !== $confirmaSenha) {
        header('Location: cadastro_usuarios.php?erro=senha_nao_confere');
        exit;
    }
    if (strlen($novaSenha) < 6) {
        header('Location: cadastro_usuarios.php?erro=senha_curta');
        exit;
    }
    $senhaParaAtualizar = $novaSenha;
} elseif ($confirmaSenha !== '') {
    header('Location: cadastro_usuarios.php?erro=confirma_sem_nova');
    exit;
}

try {
    $pdo->beginTransaction();

    if (!atualizarUsuario($id, $nome, $email, $senhaParaAtualizar)) {
        throw new Exception('Falha ao atualizar os dados do usuário.');
    }

    $stmtAtualizaEvento = $pdo->prepare("UPDATE usuarios SET id_evento = :id_evento WHERE id = :id");
    $stmtAtualizaEvento->execute([
        ':id_evento' => $idEvento,
        ':id'        => $id
    ]);

    $pdo->commit();

    header('Location: cadastro_usuarios.php?sucesso=edicao');
    exit;
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Erro ao editar usuário: " . $e->getMessage());
    header('Location: cadastro_usuarios.php?erro=1');
    exit;
}
