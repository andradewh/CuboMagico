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

// Busca apenas os alunos permitidos para o evento do usuário logado
$alunosPermitidos = obterAlunos();
$vinculosEnviados = $_POST['aluno_modalidade'] ?? [];

if (!is_array($vinculosEnviados)) {
    $vinculosEnviados = [];
}

try {
    $pdo->beginTransaction();

    // Percorre todos os alunos visíveis no evento atual (inclusive os que ficaram sem nenhuma caixa marcada)
    foreach ($alunosPermitidos as $aluno) {
        $alunoId = (int)$aluno['id'];
        $modalidadesSelecionadas = isset($vinculosEnviados[$alunoId]) && is_array($vinculosEnviados[$alunoId])
            ? $vinculosEnviados[$alunoId]
            : [];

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
