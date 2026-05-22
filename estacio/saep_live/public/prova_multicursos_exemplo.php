<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers_multicursos.php';
saep_exigir_login();
$curso_codigo = saep_curso_atual();

// Use este filtro nas páginas prova.php, selecionar_questoes.php, questoes_professor.php e relatorios.php.
$sql = "SELECT * FROM banco_questoes_saep WHERE ativo = 1 AND curso_codigo = ? ORDER BY RAND() LIMIT 40";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $curso_codigo);
$stmt->execute();
$questoes = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br"><head><meta charset="UTF-8"><title>Prova por Curso</title></head><body>
<?php include __DIR__ . '/header_multicursos_snippet.php'; ?>
<h1>Prova - <?= htmlspecialchars(saep_curso_nome($curso_codigo)) ?></h1>
<?php $n=1; while ($q = $questoes->fetch_assoc()): ?>
    <section style="border:1px solid #ddd;border-radius:10px;padding:14px;margin:14px 0;">
        <h3>Questão <?= $n++ ?></h3>
        <p><strong>Contexto:</strong> <?= nl2br(htmlspecialchars($q['contexto'])) ?></p>
        <p><strong>Comando:</strong> <?= nl2br(htmlspecialchars($q['comando'])) ?></p>
        <p>A) <?= htmlspecialchars($q['alternativa_a']) ?></p>
        <p>B) <?= htmlspecialchars($q['alternativa_b']) ?></p>
        <p>C) <?= htmlspecialchars($q['alternativa_c']) ?></p>
        <p>D) <?= htmlspecialchars($q['alternativa_d']) ?></p>
        <p>E) <?= htmlspecialchars($q['alternativa_e']) ?></p>
    </section>
<?php endwhile; ?>
</body></html>
