<?php
// ARQUIVO: edicao_aluno_modalidade.php

session_start();
include '../includes/funcs.php';
include '../includes/db_connection.php';

if (isset($_SESSION['usuario'])) {
    $nomeUsuario = obterNomeDoBancoDeDados($_SESSION['usuario']);
} else {
    header('Location: login.php');
    exit;
}

include '../includes/layout_top.php';
include '../includes/header.php';

// Função auxiliar local caso ainda não tenha sido adicionada no funcs.php
if (!function_exists('alunoTemSolvers')) {
    function alunoTemSolvers($alunoId, $modalidadeId) {
        global $pdo;
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM alunomodalidadesolver 
            WHERE aluno = :aluno AND modalidade = :modalidade
            AND (
                (solver1 != '' AND solver1 IS NOT NULL) OR 
                (solver2 != '' AND solver2 IS NOT NULL) OR 
                (solver3 != '' AND solver3 IS NOT NULL) OR 
                (solver4 != '' AND solver4 IS NOT NULL) OR 
                (solver5 != '' AND solver5 IS NOT NULL)
            )
        ");
        $stmt->execute([':aluno' => $alunoId, ':modalidade' => $modalidadeId]);
        return $stmt->fetchColumn() > 0;
    }
}

// ATUALIZADO: Utiliza a função obterAlunos() que já aplica o filtro do id_evento do usuário logado
$alunos = obterAlunos();

// Consulta para obter a lista de modalidades ativas
$sqlModalidades = "SELECT id, nome FROM modalidades WHERE ativa = 1";
$stmtModalidades = $pdo->query($sqlModalidades);
$modalidades = $stmtModalidades->fetchAll(PDO::FETCH_ASSOC);
?>
<body>
    <div class="container my-5">
        <h2 class="mb-4">
            <i class="fa-solid fa-link text-primary mr-2"></i> Vincular Competidores a Modalidades
        </h2>

        <!-- Alerta de Erro caso venha da página de processamento -->
        <?php if (isset($_GET['erro']) && $_GET['erro'] == 'possui_solvers'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-triangle-exclamation mr-2"></i> 
                <strong>Atenção:</strong> Não é possível desvincular um aluno de uma modalidade caso ele já possua registros de tempos (solvers) lançados nela.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="processa_edicao_aluno_modalidade.php" method="post">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="thead-light">
                                <tr>
                                    <th scope="col">Aluno</th>
                                    <?php
                                    // Exibe as modalidades como cabeçalhos de coluna
                                    foreach ($modalidades as $modalidade) {
                                        echo '<th scope="col" class="text-center">' . htmlspecialchars($modalidade['nome']) . '</th>';
                                    }
                                    ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($alunos)): ?>
                                    <tr>
                                        <td colspan="<?php echo count($modalidades) + 1; ?>" class="text-center text-muted py-4">
                                            Nenhum competidor cadastrado para este evento.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($alunos as $aluno): ?>
                                        <tr>
                                            <td class="font-weight-bold align-middle">
                                                <?php echo htmlspecialchars($aluno['nome']); ?>
                                            </td>
                                            <?php
                                            // Obtenha os vínculos existentes para o aluno
                                            $vinculosExistentes = obterVinculosExistentes($aluno['id']); 
                                            
                                            // Exibe as checkboxes para cada modalidade, marcando as já vinculadas
                                            foreach ($modalidades as $modalidade) {
                                                echo '<td class="text-center align-middle">';
                                                echo '<div class="custom-control custom-checkbox d-inline-block">';
                                                
                                                $vinculado = in_array($modalidade['id'], $vinculosExistentes);
                                                $temSolvers = alunoTemSolvers($aluno['id'], $modalidade['id']);
                                                
                                                $checked = $vinculado ? 'checked' : '';
                                                // Se tem solvers, desabilita a caixa visualmente
                                                $disabled = $temSolvers ? 'disabled' : '';
                                                $title = $temSolvers ? 'title="Não é possível desvincular: aluno possui tempos lançados nesta modalidade."' : '';
                                                
                                                echo '<input type="checkbox" class="custom-control-input" id="mod_' . $aluno['id'] . '_' . $modalidade['id'] . '" name="aluno_modalidade[' . $aluno['id'] . '][' . $modalidade['id'] . ']" value="1" ' . $checked . ' ' . $disabled . ' ' . $title . '>';
                                                echo '<label class="custom-control-label" for="mod_' . $aluno['id'] . '_' . $modalidade['id'] . '">';
                                                
                                                // Ícone de cadeado discreto caso tenha solvers
                                                if ($temSolvers) {
                                                    echo '<span class="text-danger ml-1" style="font-size: 11px;"><i class="fa-solid fa-lock" title="Bloqueado por possuir tempos lançados"></i></span>';
                                                }
                                                
                                                echo '</label>';
                                                echo '</div>';

                                                // CAMPO OCULTO: Essencial para elementos 'disabled', garantindo que o valor continue indo no POST
                                                if ($temSolvers) {
                                                    echo '<input type="hidden" name="aluno_modalidade[' . $aluno['id'] . '][' . $modalidade['id'] . ']" value="1">';
                                                }

                                                echo '</td>';
                                            }
                                            ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- Botão alinhado à direita com espaçamento -->
                    <div class="clearfix mt-4">
                        <button type="submit" class="btn btn-primary float-right shadow-sm">
                            <i class="fa-solid fa-floppy-disk mr-2"></i> Atualizar Vínculos
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

<?php include '../includes/layout_bottom.php'; ?>