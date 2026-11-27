<?php
// ARQUIVO: includes/auth_check.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$usuarioSessao   = $_SESSION['usuario'];
$idUsuarioLogado = (int) ($usuarioSessao['id'] ?? 0);
$isSuperuser     = (int) ($usuarioSessao['superuser'] ?? 0);

// Função auxiliar para bloquear páginas exclusivas de administrador
function exigirSuperuser() {
    global $isSuperuser;
    if ($isSuperuser !== 1) {
        http_response_code(403);
        exit('Acesso negado: permissão de administrador necessária.');
    }
}

// Função auxiliar para validar CSRF em todos os arquivos processa_*.php
function validarCsrf() {
    $enviado = $_POST['csrf_token'] ?? '';
    $sessao  = $_SESSION['csrf_token'] ?? '';
    if (empty($sessao) || !hash_equals($sessao, $enviado)) {
        http_response_code(403);
        exit('Sessão expirada ou requisição inválida (CSRF).');
    }
}
