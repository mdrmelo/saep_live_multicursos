<?php
/**
 * Importador do patch: Questões SAEP - Herzberg, Engajamento, Satisfação e QVT
 * Coloque este arquivo em /admin/importar_questoes_herzberg.php
 * Ajuste o caminho de conexao.php se necessário.
 */
require_once __DIR__ . '/../conexao.php';

$jsonPath = __DIR__ . '/../banco_itens/questoes_herzberg_engajamento_qvt.json';
if (!file_exists($jsonPath)) {
    die('Arquivo JSON não encontrado: ' . htmlspecialchars($jsonPath));
}

$conteudo = file_get_contents($jsonPath);
$dados = json_decode($conteudo, true);
if (!$dados || !isset($dados['questoes'])) {
    die('JSON inválido ou sem questões.');
}

$sqlCreate = "CREATE TABLE IF NOT EXISTS banco_questoes_saep (
  id INT AUTO_INCREMENT PRIMARY KEY,
  curso_codigo VARCHAR(50) NOT NULL,
  disciplina VARCHAR(160) NOT NULL,
  unidade VARCHAR(200) NOT NULL,
  numero INT NOT NULL,
  contexto TEXT NOT NULL,
  comando TEXT NOT NULL,
  alternativa_a TEXT NOT NULL,
  alternativa_b TEXT NOT NULL,
  alternativa_c TEXT NOT NULL,
  alternativa_d TEXT NOT NULL,
  alternativa_e TEXT NOT NULL,
  correta CHAR(1) NOT NULL,
  justificativa TEXT NOT NULL,
  nivel VARCHAR(40) DEFAULT 'medio',
  tipo VARCHAR(40) DEFAULT 'SAEP',
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($sqlCreate);

$stmt = $conn->prepare("INSERT INTO banco_questoes_saep
(curso_codigo, disciplina, unidade, numero, contexto, comando, alternativa_a, alternativa_b, alternativa_c, alternativa_d, alternativa_e, correta, justificativa, nivel, tipo)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$nivel = 'medio';
$tipo = 'SAEP';
$total = 0;
foreach ($dados['questoes'] as $q) {
    $stmt->bind_param(
        'sssisssssssssss',
        $dados['curso_codigo'],
        $dados['disciplina'],
        $dados['unidade'],
        $q['numero'],
        $q['contexto'],
        $q['comando'],
        $q['alternativas']['A'],
        $q['alternativas']['B'],
        $q['alternativas']['C'],
        $q['alternativas']['D'],
        $q['alternativas']['E'],
        $q['correta'],
        $q['justificativa'],
        $nivel,
        $tipo
    );
    if ($stmt->execute()) { $total++; }
}

echo "<h2>Importação concluída</h2>";
echo "<p>Total de questões importadas: <strong>{$total}</strong></p>";
echo "<p>Pacote: " . htmlspecialchars($dados['pacote']) . "</p>";
?>
