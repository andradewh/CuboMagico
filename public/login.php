<?php
session_start();

// Se o usuário já estiver logado, redireciona direto para o dashboard
if (isset($_SESSION['usuario'])) {
    header('Location: dash.php');
    exit;
}

// Gera token CSRF para proteger o formulário de login
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$mensagemErro = '';
if (isset($_GET['erro'])) {
    if ($_GET['erro'] === '1') {
        $mensagemErro = "E-mail ou senha inválidos. Por favor, tente novamente.";
    } elseif ($_GET['erro'] === '2') {
        $mensagemErro = "Sessão inválida ou expirada. Tente novamente.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - Cubo Mágico</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-center mb-4">Insira e-mail e senha para se conectar</h5>
                        
                        <?php if ($mensagemErro !== ''): ?>
                            <div class="alert alert-danger" role="alert">
                                <?= htmlspecialchars($mensagemErro, ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>

                        <form action="auth.php" method="post">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                            
                            <div class="form-group">
                                <label for="email">E-mail</label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="seu@email.com" autocomplete="email" required autofocus>
                            </div>
                            <div class="form-group">
                                <label for="senha">Senha</label>
                                <input type="password" name="senha" id="senha" class="form-control" placeholder="Senha" autocomplete="current-password" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Entrar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://jsdelivr.net"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
