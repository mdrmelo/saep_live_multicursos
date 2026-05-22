<?php
/**
 * Importador CSV - Turma Administração ADM-2026
 * Sistema: saep_live_multicursos
 *
 * Requisitos:
 * - Arquivo conexao.php com objeto $pdo
 * - Arquivo turma_administracao_adm_2026_corrigido.csv na mesma pasta
 */

require_once __DIR__ . '/conexao.php';

$arquivo = __DIR__ . '/turma_administracao_adm_2026_corrigido.csv';

if (!isset($pdo)) {
    die('Erro: conexão PDO não encontrada. Verifique o arquivo conexao.php.');
}

if (!file_exists($arquivo)) {
    die('Erro: arquivo CSV não encontrado em: ' . $arquivo);
}

$handle = fopen($arquivo, 'r');

if ($handle === false) {
    die('Erro: não foi possível abrir o arquivo CSV.');
}

$linha = 0;
$importados = 0;
$ignorados = 0;

while (($dados = fgetcsv($handle, 2000, ',')) !== false) {
    $linha++;

    if ($linha === 1) {
        continue;
    }

    $matricula = trim($dados[1] ?? '');
    $nome = trim($dados[2] ?? '');
    $cursoCodigo = trim($dados[3] ?? 'ADM');
    $turma = trim($dados[4] ?? 'ADM-2026');
    $perfil = trim($dados[5] ?? 'aluno');
    $status = trim($dados[6] ?? 'ativo');

    if ($matricula === '' || $nome === '') {
        $ignorados++;
        continue;
    }

    $sql = "
        INSERT INTO users (
            matricula,
            nome,
            curso_codigo,
            turma,
            perfil,
            status
        )
        VALUES (
            :matricula,
            :nome,
            :curso_codigo,
            :turma,
            :perfil,
            :status
        )
        ON DUPLICATE KEY UPDATE
            nome = VALUES(nome),
            curso_codigo = VALUES(curso_codigo),
            turma = VALUES(turma),
            perfil = VALUES(perfil),
            status = VALUES(status)
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':matricula' => $matricula,
        ':nome' => $nome,
        ':curso_codigo' => $cursoCodigo,
        ':turma' => $turma,
        ':perfil' => $perfil,
        ':status' => $status
    ]);

    $importados++;
}

fclose($handle);

echo "<h2>Importação concluída</h2>";
echo "<p>Registros importados/atualizados: {$importados}</p>";
echo "<p>Registros ignorados: {$ignorados}</p>";
?>
