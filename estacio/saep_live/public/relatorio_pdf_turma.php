<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_login();
if (!is_professor()) die('Acesso restrito.');

$curso = $_GET['curso_codigo'] ?? 'AUTOMACAO';
$turma = $_GET['turma'] ?? '';

$stmt = $pdo->prepare("
SELECT u.nome,u.matricula,t.turma,t.nota,t.acertos,t.total,t.eventos_anticola,t.fim
FROM tentativas t
JOIN usuarios u ON u.id=t.usuario_id
WHERE t.curso_codigo=? AND (?='' OR t.turma=?)
ORDER BY u.nome,t.fim DESC
");
$stmt->execute([$curso,$turma,$turma]);
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head><meta charset="utf-8"><title>Relatório PDF</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include __DIR__ . '/header.php'; ?>
<div class="container">
<div class="card">
<h2>Relatório SAEP por turma</h2>
<form method="get" class="no-print">
<label>Curso</label>
<select name="curso_codigo">
<option value="AUTOMACAO">Automação Industrial</option>
<option value="IOT">IoT</option>
<option value="DS">Desenvolvimento de Sistemas</option>
</select>
<label>Turma</label><input name="turma" value="<?=h($turma)?>" placeholder="Ex.: AUT-2026">
<button>Gerar</button>
</form>
<button onclick="window.print()" class="no-print">Exportar PDF</button>
</div>
<div class="card">
<h3>Curso: <?=h($curso)?> <?= $turma ? '| Turma: '.h($turma) : '' ?></h3>
<table>
<tr><th>Aluno</th><th>Matrícula</th><th>Turma</th><th>Nota</th><th>Acertos</th><th>Anti-cola</th><th>Data</th></tr>
<?php foreach($rows as $r): ?>
<tr>
<td><?=h($r['nome'])?></td><td><?=h($r['matricula'])?></td><td><?=h($r['turma'])?></td>
<td><?=h($r['nota'])?>%</td><td><?=h($r['acertos'])?>/<?=h($r['total'])?></td>
<td><?=h($r['eventos_anticola'])?></td><td><?=h($r['fim'])?></td>
</tr>
<?php endforeach; ?>
</table>
</div>
</div>
</body>
</html>
