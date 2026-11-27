<?php
// ARQUIVO: processa_cadastro_usuarios.php
session_start();
require_once '../includes/db_connection.php';

// Verifica quantos usuários já existem no sistema
$stmtTotal = $pdo->query("SELECT COUNT(*) as total FROM usuarios");
$totalUsuarios = (int) $stmtTotal->fetch(PDO::FETCH_ASSOC)['total'];

// 1. CONTROLE DE ACESSO:
// Se já existe pelo menos 1 usuário no banco, exige que quem está cadastrando
// esteja logado E seja superuser (administrador).
if ($totalUsuarios > 0) {
    $isLogado    = isset($_SESSION['usuario']);
    $isSuperuser = isset($_SESSION['usuario']['superuser']) && (int)$_SESSION['usuario']['superuser'] === 1;

    if (!$isLogado || !$isSuperuser) {
        http_response_code(403);
        header('Location: login.php?erro=2');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastro_usuarios.php');
    exit;
}

// 2. VALIDAÇÃO DE CSRF (se houver sessão ativa)
$tokenEnviado = $_POST['csrf_token'] ?? '';
$tokenSessao  = $_SESSION['csrf_token'] ?? '';

if (!empty($tokenSessao) && !hash_equals($tokenSessao, $tokenEnviado)) {
    header('Location: cadastro_usuarios.php?erro=sessao_invalida');
    exit;
}

// 3. LIMPEZA E VALIDAÇÃO DOS DADOS
$nome  = trim($_POST['nome'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$senha = $_POST['senha'] ?? '';

if ($nome === '' || !$email) {
    header('Location: cadastro_usuarios.php?erro=dados_invalidos');
    exit;
}

if (strlen($senha) < 8) {
    header('Location: cadastro_usuarios.php?erro=senha_curta');
    exit;
}

try {
    // 4. Verifica se o email já está em uso
    $query = "SELECT id FROM usuarios WHERE email = :email LIMIT 1";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    if ($stmt->fetch()) {
        header('Location: cadastro_usuarios.php?erro=email_em_uso');
        exit;
    }

    // 5. Define superuser apenas se o banco estiver vazio
    $superuserValue = ($totalUsuarios === 0) ? 1 : 0;

    // Hash seguro da senha
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    // 6. Insere o novo usuário no banco
    $inserirQuery = "INSERT INTO usuarios (nome, email, senha, superuser) 
                     VALUES (:nome, :email, :senha, :superuser)";
    $stmt = $pdo->prepare($inserirQuery);
    $stmt->bindValue(':nome', $nome, PDO::PARAM_STR);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->bindValue(':senha', $senhaHash, PDO::PARAM_STR);
    $stmt->bindValue(':superuser', $superuserValue, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        header('Location: cadastro_usuarios.php?sucesso=cadastro');
        exit;
    } else {
        header('Location: cadastro_usuarios.php?erro=cadastro_falhou');
        exit;
    }
} catch (PDOException $e) {
    error_log("Erro ao cadastrar usuário: " . $e->getMessage());
    header('Location: cadastro_usuarios.php?erro=cadastro_falhou');
    exit;
}
