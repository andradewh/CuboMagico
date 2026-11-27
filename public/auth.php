<?php
// Configurações mais seguras para o cookie de sessão antes de iniciar
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true, // Impede que JavaScript (XSS) leia o cookie da sessão
    'samesite' => 'Lax' // Protege contra envio de cookies em requisições externas
]);

session_start();
require_once '../includes/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// 1. Valida o Token CSRF vindo do login.php
$tokenEnviado = $_POST['csrf_token'] ?? '';
$tokenSessao  = $_SESSION['csrf_token'] ?? '';

if (empty($tokenSessao) || !hash_equals($tokenSessao, $tokenEnviado)) {
    header('Location: login.php?erro=2');
    exit;
}

// 2. Proteção simples contra força bruta (limite de 5 tentativas)
$_SESSION['tentativas_login'] = $_SESSION['tentativas_login'] ?? 0;
$_SESSION['bloqueio_login']   = $_SESSION['bloqueio_login'] ?? 0;

if (time() < $_SESSION['bloqueio_login']) {
    // Ainda está no tempo de espera por excesso de erros
    header('Location: login.php?erro=1');
    exit;
}

// 3. Limpa e valida os dados recebidos
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$senha = $_POST['senha'] ?? '';

if (empty($email) || empty($senha)) {
    header('Location: login.php?erro=1');
    exit;
}

try {
    $query = "SELECT id, nome, email, senha, superuser FROM usuarios WHERE email = :email LIMIT 1";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        // Login válido: reseta contador de erros
        unset($_SESSION['tentativas_login'], $_SESSION['bloqueio_login']);

        // Gera um novo ID de sessão para evitar roubo de sessão (Session Fixation)
        session_regenerate_id(true);

        // Renova o token CSRF para as próximas ações dentro do sistema
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        unset($usuario['senha']);
        $usuario['superuser'] = isset($usuario['superuser']) && (int)$usuario['superuser'] === 1 ? 1 : 0;

        $_SESSION['usuario'] = $usuario;

        header('Location: index.php');
        exit;
    } else {
        // Registra tentativa falha
        $_SESSION['tentativas_login']++;
        if ($_SESSION['tentativas_login'] >= 5) {
            $_SESSION['bloqueio_login'] = time() + 60; // Bloqueia por 60 segundos após 5 erros
        }

        header('Location: login.php?erro=1');
        exit;
    }
} catch (PDOException $e) {
    error_log("Erro no login: " . $e->getMessage());
    header('Location: login.php?erro=2');
    exit;
}
