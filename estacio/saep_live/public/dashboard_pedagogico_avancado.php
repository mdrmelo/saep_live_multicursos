<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_login();
if (!is_professor()) die('Acesso restrito.');

$curso = $_GET['curso_codigo'] ?? 'AUTOMACAO';
$turma = $_GET['turma'] ?? '';

$where = "1=1";
$params = [];
if ($curso !== 'TODOS') { $where .= " AND t.curso_codigo=?"; $params[] = $curso; }
if ($turma !== '') { $where .= " AND t.turma=?"; $params[] = $turma; }

$kpi = $pdo->prepare("
SELECT COUNT(DISTINCT t.usuario_id) alunos, COUNT(*) tentativas,
ROUND(AVG(t.nota),2) media, SUM(t.eventos_anticola) eventos
FROM tentativas t WHERE $where
");
$kpi->execute($params);
$dados = $kpi->fetch();

$turmas = $pdo->query("SELECT DISTINCT curso_codigo,turma FROM usuarios WHERE perfil='aluno' AND turma IS NOT NULL ORDER BY curso_codigo,turma")->fetchAll();

$modulos = $pdo->prepare("
SELECT q.modulo, ROUND(AVG(r.acertou)*100,2) media, COUNT(*) total
FROM respostas r
JOIN questoes q ON q.id=r.questao_id
JOIN tentativas t ON t.id=r.tentativa_id
WHERE $where
GROUP BY q.modulo
ORDER BY media ASC
");
$modulos->execute($params);
$dadosModulos = $modulos->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Dashboard Pedagógico Avançado</title>
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<meta http-equiv="refresh" content="30">
</head>
<body>
<?php include __DIR__ . '/header.php'; ?>
<div class="container">
<div class="card">
<h2>Dashboard Pedagógico em Tempo Real</h2>
<form method="get">
<label>Curso</label>
<select name="curso_codigo">
<option value="TODOS">Todos</option>
<option value="DS" <?= $curso==='DS'?'selected':'' ?>>Desenvolvimento de Sistemas</option>
<option value="IOT" <?= $curso==='IOT'?'selected':'' ?>>IoT</option>
<option value="AUTOMACAO" <?= $curso==='AUTOMACAO'?'selected':'' ?>>Automação Industrial</option>
</select>
<label>Turma</label>
<select name="turma">
<option value="">Todas</option>
<?php foreach($turmas as $t): ?>
<option value="<?=h($t['turma'])?>" <?= $turma===$t['turma']?'selected':'' ?>>
<?=h($t['curso_codigo'])?> - <?=h($t['turma'])?>
</option>
<?php endforeach; ?>
</select>
<button>Filtrar</button>
</form>
</div>

<div class="grid">
<div class="kpi"><h3>Alunos avaliados</h3><p><?=h($dados['alunos'] ?? 0)?></p></div>
<div class="kpi"><h3>Tentativas</h3><p><?=h($dados['tentativas'] ?? 0)?></p></div>
<div class="kpi"><h3>Média</h3><p><?=h($dados['media'] ?? 0)?>%</p></div>
<div class="kpi"><h3>Eventos anti-cola</h3><p><?=h($dados['eventos'] ?? 0)?></p></div>
</div>

<div class="card">
<h3>Heatmap de competências / módulos SAEP</h3>
<table>
<tr><th>Módulo</th><th>Média</th><th>Itens respondidos</th><th>Diagnóstico</th></tr>
<?php foreach($dadosModulos as $m): 
$media = (float)$m['media'];
$cor = $media >= 70 ? '#d7f8df' : ($media >= 50 ? '#fff4cc' : '#ffd6d6');
$diag = $media >= 70 ? 'Domínio adequado' : ($media >= 50 ? 'Reforço recomendado' : 'Intervenção pedagógica necessária');
?>
<tr style="background:<?=$cor?>">
<td><?=h($m['modulo'])?></td>
<td><?=h($m['media'])?>%</td>
<td><?=h($m['total'])?></td>
<td><?=$diag?></td>
</tr>
<?php endforeach; ?>
</table>
</div>

<div class="card"><h3>Gráfico por módulo</h3><canvas id="grafico"></canvas></div>
</div>
<script>
const labels = <?=json_encode(array_column($dadosModulos,'modulo'), JSON_UNESCAPED_UNICODE)?>;
const values = <?=json_encode(array_map('floatval', array_column($dadosModulos,'media')))?>;
new Chart(document.getElementById('grafico'), {
 type: 'bar',
 data: { labels, datasets: [{ label: 'Média por módulo (%)', data: values }] },
 options: { scales: { y: { min: 0, max: 100 } } }
});
</script>
</body>
</html>
