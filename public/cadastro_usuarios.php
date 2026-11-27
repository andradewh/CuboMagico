<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/funcs.php';

// Garante que existe um token CSRF ativo na sessão
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8');

// 1. Verifica se já há usuários no sistema
$stmt = $pdo->query("SELECT COUNT(*) as total FROM usuarios");
$totalUsuarios = (int) $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Se já houver usuários, exige login
if ($totalUsuarios > 0 && !isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$usuarioLogado   = $_SESSION['usuario'] ?? null;
$isSuperuser     = 0;
$idUsuarioLogado = -1;

if (is_array($usuarioLogado)) {
    $isSuperuser     = isset($usuarioLogado['superuser']) ? (int) $usuarioLogado['superuser'] : 0;
    $idUsuarioLogado = isset($usuarioLogado['id']) ? (int) $usuarioLogado['id'] : -1;
}

// 2. Busca lista de usuários (Superuser vê todos; usuário comum vê apenas a si mesmo)
if ($isSuperuser === 1) {
    $sql    = "SELECT id, nome, email, superuser, id_evento FROM usuarios ORDER BY id ASC";
    $result = $pdo->query($sql);
} else {
    $sql    = "SELECT id, nome, email, superuser, id_evento FROM usuarios WHERE id = :id";
    $result = $pdo->prepare($sql);
    $result->bindValue(':id', $idUsuarioLogado, PDO::PARAM_INT);
    $result->execute();
}
?>

<?php include '../includes/layout_top.php'; ?>
<?php include '../includes/header.php'; ?>

<?php if ($isSuperuser === 1 || $totalUsuarios === 0): ?>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-center">Cadastro de Usuário</h5>
                        <form action="processa_cadastro_usuarios.php" method="post">
                            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                            
                            <div class="form-group">
                                <label for="nome">Nome</label>
                                <input type="text" name="nome" id="nome" class="form-control" placeholder="Nome" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="Email" required>
                            </div>
                            <div class="form-group">
                                <label for="senha">Senha (mínimo 8 caracteres)</label>
                                <input type="password" name="senha" id="senha" class="form-control" placeholder="Senha" minlength="8" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Cadastrar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="m-5">
    <h3 class="mb-3">Lista de Usuários</h3>

    <table class="table table-hover table-bordered border border-black rounded table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Superuser</th> 
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($user_data = $result->fetch(PDO::FETCH_ASSOC)): 
                $idRegistro       = (int) $user_data['id'];
                $nomeSeguro       = htmlspecialchars($user_data['nome'], ENT_QUOTES, 'UTF-8');
                $emailSeguro      = htmlspecialchars($user_data['email'], ENT_QUOTES, 'UTF-8');
                $ehProprioUsuario = ($idUsuarioLogado === $idRegistro);

                $podeEditar      = $ehProprioUsuario || ($isSuperuser === 1);
                $podeDeletar     = ($isSuperuser === 1 && !$ehProprioUsuario);
                $podeDesvincular = ($isSuperuser === 1 && !empty($user_data['id_evento']));
            ?>
                <tr>
                    <td><?= $idRegistro ?></td>
                    <td><?= $nomeSeguro ?></td>
                    <td><?= $emailSeguro ?></td>
                    <td><?= (int)$user_data['superuser'] === 1 ? '<span class="badge badge-primary">Sim</span>' : 'Não' ?></td>
                    <td class="d-flex align-items-center">
                        <?php if ($podeEditar): ?>
                            <a class="btn btn-sm btn-success edit-btn mr-2" data-toggle="modal"
                               data-target="#pageModal" data-id="<?= $idRegistro ?>">Editar</a>
                        <?php endif; ?>

                        <?php if ($podeDesvincular): ?>
                            <form method="post" action="processa_desvincular_evento.php" onsubmit="return confirm('Deseja realmente desvincular este usuário do evento atual?');">
                                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                <input type="hidden" name="id" value="<?= $idRegistro ?>">
                                <button type="submit" class="btn btn-sm btn-warning mr-2 text-white" title="Desvincular do evento">Desvincular</button>
                            </form>
                        <?php endif; ?>

                        <?php if ($podeDeletar): ?>
                            <form method="post" action="processa_apaga_usuario.php" onsubmit="return confirm('Tem certeza que deseja apagar este usuário? Esta ação é irreversível.');">
                                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                <input type="hidden" name="id" value="<?= $idRegistro ?>">
                                <button type="submit" class="btn btn-sm btn-danger delete-btn mr-2">Deletar</button>
                            </form>
                        <?php endif; ?>

                        <?php if (!$podeEditar && !$podeDeletar && !$podeDesvincular): ?>
                            <span class="text-muted">Sem Ação</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="pageModal" tabindex="-1" role="dialog" aria-labelledby="pageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" id="minha-modal-div">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pageModalLabel">Edição de Usuários</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="pageContent"></div>
        </div>
    </div>
</div>

<script>
$(document).on('click', '.edit-btn', function() {
    var id = $(this).data('id');
    $('#pageContent').html('<p class="text-center p-4">Carregando formulário...</p>');
    $.ajax({
        type: 'POST',
        url: 'edicao_usuario.php',
        data: { id: id },
        success: function(data) {
            $('#pageContent').html(data);
        },
        error: function(xhr) {
            var errorMessage = xhr.responseText || 'Erro ao carregar a página de edição.';
            $('#pageContent').html('<div class="alert alert-danger" role="alert">' + errorMessage + '</div>');
        }
    });
});
</script>

<?php include '../includes/layout_bottom.php'; ?>
