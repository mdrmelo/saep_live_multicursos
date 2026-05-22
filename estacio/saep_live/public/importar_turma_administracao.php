<?php
// PATCH: Importação CSV da turma Administração
// Arquivo esperado: turma_administracao_adm_2026.csv

require_once __DIR__ . '/conexao.php';

$arquivo = __DIR__ . '/turma_administracao_adm_2026.csv';

if (!file_exists($arquivo)) {
    die("Arquivo CSV não encontrado: " . $arquivo);
}

$handle = fopen($arquivo, 'r');
if (!$handle) {
    die("Não foi possível abrir o CSV.");
}

$linha = 0;
$importados = 0;

while (($dados = fgetcsv($handle, 1000, ',')) !== false) {
    $linha++;

    if ($linha === 1) {
        continue;
    }

    $matricula = trim($dados[1] ?? '');
    $nome = trim($dados[2] ?? '');
    $curso_codigo = trim($dados[3] ?? 'ADM');
    $turma = trim($dados[4] ?? 'ADM-2026');
    $perfil = trim($dados[5] ?? 'aluno');
    $status = trim($dados[6] ?? 'ativo');

    if ($matricula === '' || $nome === '') {
        continue;
    }

    $sql = "
        INSERT INTO users (matricula, nome, curso_codigo, turma, perfil, status)
        VALUES (:matricula, :nome, :curso_codigo, :turma, :perfil, :status)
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
        ':curso_codigo' => $curso_codigo,
        ':turma' => $turma,
        ':perfil' => $perfil,
        ':status' => $status
    ]);

    $importados++;
}

fclose($handle);

echo "Importação concluída. Registros processados: {$importados}";