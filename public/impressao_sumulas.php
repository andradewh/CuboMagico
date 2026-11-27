<?php
// ======================================================
// ARQUIVO: impressao_sumulas.php
// Sistema Cubo Mágico Competições
// 4 súmulas por folha A4
// ======================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once '../includes/funcs.php';
include_once '../includes/db_connection.php';

// ======================================================
// AUTENTICAÇÃO
// ======================================================

if (!isset($_SESSION['usuario']) || empty($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$usuarioLogado = $_SESSION['usuario'];

$userId = is_array($usuarioLogado)
    ? ($usuarioLogado['id'] ?? null)
    : null;

$userEmail = is_array($usuarioLogado)
    ? ($usuarioLogado['email'] ?? null)
    : $usuarioLogado;

// ======================================================
// IDENTIFICAÇÃO DO USUÁRIO E EVENTO
// ======================================================

$stmtUser = $pdo->prepare("
    SELECT id_evento, superuser
    FROM usuarios
    WHERE id = :id OR email = :email
    LIMIT 1
");

$stmtUser->execute([
    ':id' => $userId,
    ':email' => $userEmail
]);

$userData = $stmtUser->fetch(PDO::FETCH_ASSOC);

if (!$userData) {
    header('Location: login.php');
    exit;
}

$idEventoCorrente = $userData['id_evento'] ?? null;
$isSuperuser = $userData['superuser'] ?? 0;

// ======================================================
// LAYOUT DO SISTEMA
// ======================================================

include '../includes/layout_top.php';
include '../includes/header.php';
    
// ======================================================
// CAPTURA DE FILTRO POR ALUNO (SE HOUVER)
// ======================================================
$alunoFiltroId = isset($_GET['aluno_id']) ? intval($_GET['aluno_id']) : null;

// ======================================================
// CONSULTA DAS INSCRIÇÕES
// ======================================================

$sql = "
    SELECT
        a.id AS aluno_id,
        a.nome AS aluno_nome,
        m.id AS modalidade_id,
        m.nome AS modalidade_nome

    FROM alunomodalidade am

    INNER JOIN alunos a
        ON am.aluno = a.id

    INNER JOIN modalidades m
        ON am.modalidade = m.id

    WHERE m.ativa = 1
";

// Parâmetros para o execute
$params = [];

if ($idEventoCorrente) {
    $sql .= " AND a.id_evento = :id_evento";
    $params[':id_evento'] = $idEventoCorrente;
}

// Se foi passado um ID de aluno específico na URL, filtra por ele também
if ($alunoFiltroId) {
    $sql .= " AND a.id = :aluno_id";
    $params[':aluno_id'] = $alunoFiltroId;
}

$sql .= "
    ORDER BY
        m.nome ASC,
        a.nome ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$inscricoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ======================================================
// DIVISÃO EM FOLHAS DE 4 ALUNOS
// ======================================================

$totalInscricoes = count($inscricoes);
$folhas = array_chunk($inscricoes, 4);

?>

<style>

/* =====================================================
   VISUALIZAÇÃO NORMAL (TELA)
===================================================== */

.painel-controle {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 30px;
}

#area-impressao {
    width: 100%;
}

.folha-a4 {
    display: grid;
    grid-template-columns: repeat(2, 98mm);
    grid-template-rows: repeat(2, 140mm);
    gap: 15px;
    justify-content: center;
    width: fit-content;
    margin: 0 auto 1px auto;
    padding: 20px;
    background: #e9ecef;
    border-radius: 8px;
}

.sumula {
    position: relative;
    width: 98mm;
    height: 140mm;
    box-sizing: border-box;
    background: #fff;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    overflow: hidden;
}

.img-sumula {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: fill;
    z-index: 1;
}

.campo {
    position: absolute;
    display: flex;
    align-items: center;
    font-weight: bold;
    color: #000;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    z-index: 2;
}

/* POSICIONAMENTO DOS CAMPOS */
.campo-categoria {
    top: 30.5%;
    left: 6.5%;
    width: 65%;
    height: 4.5%;
    font-size: 13px;
}

.campo-round {
    top: 30.8%;
    left: 84%;
    width: 10%;
    height: 4.5%;
    justify-content: center;
    font-size: 13px;
}

.campo-id {
    top: 40.5%;
    left: 3.5%;
    width: 11%;
    height: 4.5%;
    justify-content: center;
    font-size: 13px;
}

.campo-nome {
    top: 40.5%;
    left: 22.5%;
    width: 69%;
    height: 4.5%;
    font-size: 13px;
}


/* =====================================================
   IMPRESSÃO / PDF (CORREÇÃO MILIMÉTRICA)
===================================================== */

/* Só existe na impressão */
#print-root { display: none; }

@media print {

    @page {
        size: A4 portrait;
        margin: 0;
    }

    html, body {
        width: 210mm !important;
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    /* Remove TUDO que não for a área de impressão (sem ocupar espaço) */
    body > *:not(#print-root) {
        display: none !important;
    }

    #print-root {
        display: block !important;
        width: 210mm;
        margin: 0;
        padding: 0;
    }

    #print-root .folha-a4 {
        display: grid !important;
        width: 210mm !important;
        height: 296mm !important; /* 1mm a menos evita página em branco */
        margin: 0 !important;
        padding: 0 !important;
        grid-template-columns: 105mm 105mm !important;
        grid-template-rows: 148mm 148mm !important;
        gap: 0 !important;
        background: #fff !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        overflow: hidden !important;
        break-after: page;
        page-break-after: always;
    }

    #print-root .folha-a4:last-child {
        break-after: auto;
        page-break-after: auto;
    }

    #print-root .sumula {
        position: relative !important;
        width: 105mm !important;
        height: 148mm !important;
        margin: 0 !important;
        box-shadow: none !important;
        overflow: hidden !important;
        break-inside: avoid;
    }

    #print-root .img-sumula {
        width: 105mm !important;
        height: 148mm !important;
        object-fit: fill !important;
    }
}

@media screen and (max-width: 850px) {
    .folha-a4 {
        transform-origin: top center;
    }
}

</style>


<!-- =====================================================
     ÁREA DE IMPRESSÃO
===================================================== -->

<div id="area-impressao">

    <!-- PAINEL DE CONTROLE -->

    <div class="painel-controle d-flex justify-content-between align-items-center shadow-sm">

        <div>
            <h2>
                <i class="fa-solid fa-print text-primary mr-2"></i>
                Geração de Súmulas
            </h2>

            <p class="text-muted mb-0">
                Total de súmulas a serem geradas com base nas inscrições:
                <strong>
                    <?php echo $totalInscricoes; ?>
                </strong>
            </p>

            <small class="text-muted">
                <?php echo count($folhas); ?>
                folha(s) A4 serão geradas.
            </small>
        </div>

        <div>
            <button
                type="button"
                onclick="imprimirSumulas()"
                class="btn btn-primary btn-lg shadow-sm"
            >
                <i class="fa-solid fa-file-pdf mr-2"></i>
                Imprimir Súmulas
            </button>
        </div>

    </div>


    <!-- =================================================
         MENSAGEM QUANDO NÃO EXISTIREM INSCRIÇÕES
    ================================================== -->

    <?php if (empty($inscricoes)): ?>

        <div class="alert alert-warning text-center p-4">
            Nenhuma inscrição encontrada para gerar súmulas neste evento.
        </div>

    <?php else: ?>


        <!-- =================================================
             GERAÇÃO DAS FOLHAS
        ================================================== -->

        <?php foreach ($folhas as $folha): ?>

            <div class="folha-a4">

                <?php foreach ($folha as $row): ?>

                    <?php
                    $nomeAluno = $row['aluno_nome'] ?? '';
                    $tamanhoNome = mb_strlen($nomeAluno, 'UTF-8');
                    $fontSize = $tamanhoNome > 30 ? '11px' : '13px';
                    ?>

                    <div class="sumula">

                        <!-- IMAGEM BASE DA SÚMULA -->
                        <img
                            src="/cubo/CuboMagico/assets/img/sumula.png"
                            class="img-sumula"
                            alt="Súmula"
                        >

                        <!-- CATEGORIA -->
                        <div class="campo campo-categoria">
                            <?php
                            echo htmlspecialchars(
                                $row['modalidade_nome'],
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>
                        </div>

                        <!-- ROUND -->
                        <div class="campo campo-round">
                            1
                        </div>

                        <!-- ID -->
                        <div class="campo campo-id">
                            <?php
                            echo htmlspecialchars(
                                $row['aluno_id'],
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>
                        </div>

                        <!-- NOME -->
                        <div
                            class="campo campo-nome"
                            style="font-size: <?php echo $fontSize; ?>;"
                        >
                            <?php
                            echo htmlspecialchars(
                                $nomeAluno,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>
                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>


<!-- =====================================================
     IMPRESSÃO: AGUARDA O CARREGAMENTO DAS IMAGENS
===================================================== -->

<script>

function imprimirSumulas() {

    const folhas = document.querySelectorAll('#area-impressao .folha-a4');
    if (!folhas.length) return;

    // Monta o HTML só com as folhas (mantém os estilos inline, como o font-size do nome)
    let htmlFolhas = '';
    folhas.forEach(function (folha) {
        htmlFolhas += folha.outerHTML;
    });

    const html = `<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Súmulas</title>
<style>
    @page { size: A4 portrait; margin: 0; }

    * { box-sizing: border-box; }

    html, body {
        margin: 0;
        padding: 0;
        width: 210mm;
        background: #fff;
        font-family: Arial, Helvetica, sans-serif;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .folha-a4 {
        display: grid;
        grid-template-columns: 105mm 105mm;
        grid-template-rows: 148mm 148mm;
        width: 210mm;
        height: 296mm;
        margin: 0;
        padding: 0;
        overflow: hidden;
        break-after: page;
        page-break-after: always;
    }
    .folha-a4:last-child {
        break-after: auto;
        page-break-after: auto;
    }

    .sumula {
        position: relative;
        width: 105mm;
        height: 148mm;
        overflow: hidden;
        break-inside: avoid;
    }

    .img-sumula {
        position: absolute;
        top: 0; left: 0;
        width: 100%;
        height: 100%;
        object-fit: fill;
        z-index: 1;
    }

    .campo {
        position: absolute;
        display: flex;
        align-items: center;
        font-weight: bold;
        color: #000;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        z-index: 2;
    }
    .campo-categoria { top: 30.5%; left: 6.5%;  width: 65%; height: 4.5%; font-size: 13px; }
    .campo-round     { top: 30.8%; left: 84%;   width: 10%; height: 4.5%; font-size: 13px; justify-content: center; }
    .campo-id        { top: 40.5%; left: 3.5%;  width: 11%; height: 4.5%; font-size: 13px; justify-content: center; }
    .campo-nome      { top: 40.5%; left: 22.5%; width: 69%; height: 4.5%; font-size: 13px; }
</style>
</head>
<body>
${htmlFolhas}
</body>
</html>`;

    // Remove iframe antigo, se existir
    const antigo = document.getElementById('iframe-impressao');
    if (antigo) antigo.remove();

    const iframe = document.createElement('iframe');
    iframe.id = 'iframe-impressao';
    iframe.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';
    document.body.appendChild(iframe);

    const doc = iframe.contentWindow.document;
    doc.open();
    doc.write(html);
    doc.close();

    // Espera as imagens do iframe carregarem antes de imprimir
    const imagens = Array.from(doc.images);
    const promessas = imagens.map(function (img) {
        if (img.complete && img.naturalWidth > 0) return Promise.resolve();
        return new Promise(function (resolve) {
            img.addEventListener('load', resolve, { once: true });
            img.addEventListener('error', resolve, { once: true });
        });
    });

    Promise.all(promessas).then(function () {
        iframe.contentWindow.focus();
        iframe.contentWindow.print();
    });
}

</script>


<?php
// ======================================================
// FINALIZAÇÃO
// ======================================================

include '../includes/layout_bottom.php';
?>