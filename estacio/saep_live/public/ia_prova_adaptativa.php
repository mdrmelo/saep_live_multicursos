<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_login();
if (!is_professor()) die('Acesso restrito.');

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $curso = $_POST['curso_codigo'];
    $turma = $_POST['turma'];
    $qtd = (int)$_POST['quantidade'];
    $titulo = $_POST['titulo'];

    $stmt = $pdo->prepare("
        SELECT q.modulo, ROUND(AVG(r.acertou)*100,2) media
        FROM respostas r
        JOIN questoes q ON q.id=r.questao_id
        JOIN tentativas t ON t.id=r.tentativa_id
        WHERE t.curso_codigo=? AND (?='' OR t.turma=?)
        GROUP BY q.modulo
        ORDER BY media ASC
        LIMIT 3
    ");
    $stmt->execute([$curso,$turma,$turma]);
    $fracos = $stmt->fetchAll();

    $pdo->beginTransaction();
    $pdo->prepare("INSERT INTO provas (titulo,curso_codigo,turma,modo,dificuldade,quantidade,tempo_minutos,criado_por) VALUES (?,?,?,?,?,?,?,?)")
        ->execute([$titulo,$curso,$turma,'adaptativa','adaptativa',$qtd,60,$_SESSION['user']['id']]);
    $provaId = $pdo->lastInsertId();

    $ids = [];
    if ($fracos) {
        foreach ($fracos as $f) {
            $take = max(1, floor($qtd / count($fracos)));
            $q = $pdo->prepare("SELECT id FROM questoes WHERE curso_codigo=? AND modulo=? AND ativo=1 ORDER BY RAND() LIMIT $take");
            $q->execute([$curso,$f['modulo']]);
            foreach($q as $row) $ids[] = $row['id'];
        }
    }

    if (count($ids) < $qtd) {
        $faltam = $qtd - count($ids);
        $not = $ids ? "AND id NOT IN (" . implode(',', array_map('intval',$ids)) . ")" : "";
        $q = $pdo->prepare("SELECT id FROM questoes WHERE curso_codigo=? AND ativo=1 $not ORDER BY RAND() LIMIT $faltam");
        $q->execute([$curso]);
        foreach($q as $row) $ids[] = $row['id'];
    }

    $ins = $pdo->prepare("INSERT INTO prova_questoes (prova_id,questao_id,ordem) VALUES (?,?,?)");
    $ordem = 1;
    foreach($ids as $id) $ins->execute([$provaId,$id,$ordem++]);

    $pdo->commit();
    $msg = "Prova adaptativa criada com sucesso. ID: " . $provaId;
}

$turmas = $pdo->query("SELECT DISTINCT curso_codigo,turma FROM usuarios WHERE perfil='aluno' AND turma IS NOT NULL ORDER BY curso_codigo,turma")->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head><meta charset="utf-8"><title>IA Prova Adaptativa</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include __DIR__ . '/header.php'; ?>
<div class="container">
<div class="card">
<h2>IA gerando prova adaptativa</h2>
<p>O sistema prioriza módulos em que a turma teve menor desempenho.</p>
<?php if($msg): ?><div class="alert"><?=h($msg)?></div><?php endif; ?>
<form method="post">
<label>Título</label><input name="titulo" value="Prova Adaptativa SAEP">
<label>Curso</label>
<select name="curso_codigo">
<option value="DS">Desenvolvimento de Sistemas</option>
<option value="IOT">IoT</option>
<option value="AUTOMACAO">Automação Industrial</option>
</select>
<label>Turma</label>
<select name="turma"><option value="">Todas</option>
<?php foreach($turmas as $t): ?>
<option value="<?=h($t['turma'])?>"><?=h($t['curso_codigo'])?> - <?=h($t['turma'])?></option>
<?php endforeach; ?>
</select>
<label>Quantidade</label><input type="number" name="quantidade" value="30" min="5" max="100">
<button>Gerar prova adaptativa</button>
</form>
</div>
</div>
</body>
</html>
