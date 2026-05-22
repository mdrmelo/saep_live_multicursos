<?php
/**
 * Snippet de Dashboard - Administração
 * Pode ser incluído no painel administrativo do sistema.
 */

$curso_codigo = $_GET['curso_codigo'] ?? 'ADM';

$sqlTotalAlunos = "
    SELECT COUNT(*) AS total
    FROM users
    WHERE curso_codigo = :curso_codigo
      AND perfil = 'aluno'
      AND status = 'ativo'
";

$stmt = $pdo->prepare($sqlTotalAlunos);
$stmt->execute([':curso_codigo' => $curso_codigo]);
$totalAlunos = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

$sqlTotalQuestoes = "
    SELECT COUNT(*) AS total
    FROM questoes_saep
    WHERE curso_codigo = :curso_codigo
      AND status = 'ativa'
";

$stmt = $pdo->prepare($sqlTotalQuestoes);
$stmt->execute([':curso_codigo' => $curso_codigo]);
$totalQuestoes = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

$sqlTurmas = "
    SELECT 
        t.*,
        (
            SELECT COUNT(*)
            FROM users u
            WHERE u.curso_codigo = t.curso_codigo
              AND u.turma = t.turma
              AND u.perfil = 'aluno'
        ) AS total_alunos
    FROM turmas t
    WHERE t.curso_codigo = :curso_codigo
    ORDER BY t.turma
";

$stmt = $pdo->prepare($sqlTurmas);
$stmt->execute([':curso_codigo' => $curso_codigo]);
$turmas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="cards-dashboard">
    <div class="card">
        <h3>Curso</h3>
        <p>Administração</p>
    </div>

    <div class="card">
        <h3>Total de Alunos</h3>
        <p><?= htmlspecialchars($totalAlunos, ENT_QUOTES, 'UTF-8') ?></p>
    </div>

    <div class="card">
        <h3>Questões SAEP</h3>
        <p><?= htmlspecialchars($totalQuestoes, ENT_QUOTES, 'UTF-8') ?></p>
    </div>
</section>

<table>
    <thead>
        <tr>
            <th>Turma</th>
            <th>Nome da Turma</th>
            <th>Ano Letivo</th>
            <th>Turno</th>
            <th>Total de Alunos</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($turmas as $turma): ?>
            <tr>
                <td><?= htmlspecialchars($turma['turma'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($turma['nome_turma'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($turma['ano_letivo'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($turma['turno'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($turma['total_alunos'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
