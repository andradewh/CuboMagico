<?php
// ARQUIVO: public/processa_edicao_aluno_modalidade.php
session_start();

require_once '../includes/db_connection.php';
require_once '../includes/funcs.php';

if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: edicao_alunos_modalidades.php');
    exit;
}

// Função auxiliar de verificação caso ainda não esteja no funcs.php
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

// Busca apenas os alunos permitidos para o evento do usuário logado
$alunosPermitidos = obterAlunos();
$vinculosEnviados = $_POST['aluno_modalidade'] ?? [];

if (!is_array($vinculosEnviados)) {
    $vinculosEnviados = [];
}

try {
    $pdo->beginTransaction();

    // Percorre todos os alunos visíveis no evento atual
    foreach ($alunosPermitidos as $aluno) {
        $alunoId = (int)$aluno['id'];
        $modalidadesSelecionadas = isset($vinculosEnviados[$alunoId]) && is_array($vinculosEnviados[$alunoId])
            ? $vinculosEnviados[$alunoId]
            : [];

        // Obtém os vínculos que o aluno já possuía antes de salvar
        $vinculosAtuais = obterVinculosExistentes($alunoId);

        // Validação de segurança: Verifica se tentou desvincular alguma modalidade que possui solvers
        foreach ($vinculosAtuais as $modalidadeId) {
            // Se estava vinculado antes, mas NÃO foi enviado agora (ou seja, foi desmarcado)
            if (!isset($modalidadesSelecionadas[$modalidadeId])) {
                if (alunoTemSolvers($alunoId, $modalidadeId)) {
                    // Cancela tudo e redireciona com erro específico
                    $pdo->rollBack();
                    header('Location: edicao_alunos_modalidades.php?erro=possui_solvers');
                    exit;
                }
            }
        }

        // Se passou na validação, prossegue com a atualização normal dos vínculos
        inserirVinculoAlunoModalidade($alunoId, $modalidadesSelecionadas);
    }

    $pdo->commit();
    header('Location: edicao_alunos_modalidades.php?sucesso=1');
    exit;
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Erro ao atualizar vínculos aluno-modalidade: " . $e->getMessage());
    header('Location: edicao_alunos_modalidades.php?erro=1');
    exit;
}