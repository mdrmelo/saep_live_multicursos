<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_login();
if (!is_professor()) die('Acesso restrito.');

$rows = $pdo->query("
SELECT u.nome,u.turma,t.curso_codigo,t.nota,t.status,t.eventos_anticola,t.fim
FROM tentativas t
JOIN usuarios u ON u.id=t.usuario_id
ORDER BY t.id DESC
LIMIT 20
")->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Painel TV</title>
<link rel="stylesheet" href="style.css">
<meta http-equiv="refresh" content="10">
<style>
body{background:#071d33;color:white}
.card{background:#0b2f57;color:white}
table{font-size:22px}
th{background:#123f70;color:white}
td,th{border-color:#37618a}
.header{display:none}
</style>
</head>
<body>
<div class="container">
<div class="card">
<h1>Painel SAEP em Tempo Real</h1>
<p>Atualização automática a cada 10 segundos</p>
<table>
<tr><th>Aluno</th><th>Turma</th><th>Curso</th><th>Nota</th><th>Status</th><th>Anti-cola</th></tr>
<?php foreach($rows as $r): ?>
<tr>
<td><?=h($r['nome'])?></td><td><?=h($r['turma'])?></td><td><?=h($r['curso_codigo'])?></td>
<td><?=h($r['nota'])?>%</td><td><?=h($r['status'])?></td><td><?=h($r['eventos_anticola'])?></td>
</tr>
<?php endforeach; ?>
</table>
</div>
</div>
</body>
</html>
