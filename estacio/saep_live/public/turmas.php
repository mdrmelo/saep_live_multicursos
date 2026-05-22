<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$mysqli = new mysqli("localhost", "root", "", "saep_live_multicursos");

if ($mysqli->connect_error) {
    die("Erro na conexão: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");

$usuarioLogado =
    $_SESSION['usuario_id'] ??
    $_SESSION['user_id'] ??
    $_SESSION['id_usuario'] ??
    ($_SESSION['user']['id'] ?? null);

if (!$usuarioLogado) {
    header("Location: index.php");
    exit;
}

$perfil =
    $_SESSION['perfil'] ??
    ($_SESSION['user']['perfil'] ?? '');

if ($perfil !== 'professor') {
    die('Acesso restrito.');
}

function h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function preparar($mysqli, $sql) {
    $stmt = $mysqli->prepare($sql);

    if (!$stmt) {
        die(
            "<h2>Erro SQL no prepare()</h2>" .
            "<p><strong>Erro:</strong> " . h($mysqli->error) . "</p>" .
            "<pre>" . h($sql) . "</pre>"
        );
    }

    return $stmt;
}

function executar_query($mysqli, $sql) {
    $res = $mysqli->query($sql);

    if (!$res) {
        die(
            "<h2>Erro SQL na query()</h2>" .
            "<p><strong>Erro:</strong> " . h($mysqli->error) . "</p>" .
            "<pre>" . h($sql) . "</pre>"
        );
    }

    return $res;
}

executar_query($mysqli, "
CREATE TABLE IF NOT EXISTS turmas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  curso_codigo VARCHAR(20) NOT NULL,
  turma VARCHAR(80) NOT NULL,
  nome_turma VARCHAR(160) DEFAULT NULL,
  ano_letivo VARCHAR(20) DEFAULT NULL,
  turno VARCHAR(40) DEFAULT NULL,
  unidade VARCHAR(120) DEFAULT NULL,
  professor_responsavel VARCHAR(160) DEFAULT NULL,
  status ENUM('ativa','inativa','concluida') DEFAULT 'ativa',
  observacoes TEXT,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_turma_curso (curso_codigo, turma)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

$msg = '';
$edit = null;

if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];

    $stmt = preparar($mysqli, "UPDATE turmas SET status='inativa' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: turmas.php");
    exit;
}

if (isset($_GET['reativar'])) {
    $id = (int)$_GET['reativar'];

    $stmt = preparar($mysqli, "UPDATE turmas SET status='ativa' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: turmas.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $stmt = preparar($mysqli, "SELECT * FROM turmas WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $edit = $stmt->get_result()->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    $curso_codigo = trim($_POST['curso_codigo'] ?? '');
    $turma = trim($_POST['turma'] ?? '');
    $nome_turma = trim($_POST['nome_turma'] ?? '');
    $ano_letivo = trim($_POST['ano_letivo'] ?? '');
    $turno = trim($_POST['turno'] ?? '');
    $unidade = trim($_POST['unidade'] ?? '');
    $professor = trim($_POST['professor_responsavel'] ?? '');
    $status = trim($_POST['status'] ?? 'ativa');
    $obs = trim($_POST['observacoes'] ?? '');

    if ($id > 0) {
        $stmt = preparar(
            $mysqli,
            "UPDATE turmas SET
                curso_codigo=?,
                turma=?,
                nome_turma=?,
                ano_letivo=?,
                turno=?,
                unidade=?,
                professor_responsavel=?,
                status=?,
                observacoes=?
             WHERE id=?"
        );

        $stmt->bind_param(
            "sssssssssi",
            $curso_codigo,
            $turma,
            $nome_turma,
            $ano_letivo,
            $turno,
            $unidade,
            $professor,
            $status,
            $obs,
            $id
        );

        $stmt->execute();
        $msg = "Turma atualizada com sucesso.";
    } else {
        $stmt = preparar(
            $mysqli,
            "INSERT INTO turmas
            (
                curso_codigo,
                turma,
                nome_turma,
                ano_letivo,
                turno,
                unidade,
                professor_responsavel,
                status,
                observacoes
            )
            VALUES (?,?,?,?,?,?,?,?,?)"
        );

        $stmt->bind_param(
            "sssssssss",
            $curso_codigo,
            $turma,
            $nome_turma,
            $ano_letivo,
            $turno,
            $unidade,
            $professor,
            $status,
            $obs
        );

        $stmt->execute();
        $msg = "Turma cadastrada com sucesso.";
    }

    $edit = null;
}

$filtroCurso = $_GET['curso_codigo'] ?? 'TODOS';

$cursos = [
    'DS' => 'Desenvolvimento de Sistemas',
    'IOT' => 'Internet das Coisas',
    'AUTOMACAO' => 'Automação Industrial'
];

$subqueryTotal = "(
    SELECT COUNT(*)
    FROM usuarios u
    WHERE u.curso_codigo = t.curso_codigo
      AND u.turma = t.turma
      AND u.perfil = 'aluno'
) AS total_alunos";

if ($filtroCurso !== 'TODOS') {
    $stmt = preparar(
        $mysqli,
        "SELECT t.*, $subqueryTotal
         FROM turmas t
         WHERE t.curso_codigo=?
         ORDER BY t.curso_codigo, t.turma"
    );

    $stmt->bind_param("s", $filtroCurso);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = executar_query(
        $mysqli,
        "SELECT t.*, $subqueryTotal
         FROM turmas t
         ORDER BY t.curso_codigo, t.turma"
    );
}
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Cadastro de Turmas</title>
<link rel="stylesheet" href="style.css">

<style>
body {
    font-family: Arial;
    background: #f4f6f8;
    margin: 0;
    color: #222;
}

.container {
    max-width: 1150px;
    margin: 22px auto;
    padding: 0 15px;
}

.card {
    background: #fff;
    padding: 20px;
    border-radius: 14px;
    margin: 14px 0;
    box-shadow: 0 2px 10px #0001;
}

input, select, textarea, button {
    width: 100%;
    box-sizing: border-box;
    padding: 10px;
    margin: 6px 0 12px;
    border: 1px solid #bbb;
    border-radius: 8px;
}

button {
    background: #0b5ed7;
    color: #fff;
    border: 0;
}

.secondary {
    background: #198754;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    border-bottom: 1px solid #ddd;
    padding: 9px;
    text-align: left;
}

th {
    background: #eee;
}

.alert {
    background: #e8f8ec;
    border-left: 5px solid #198754;
    padding: 10px;
    border-radius: 8px;
}
</style>
</head>

<body>

<?php
if (file_exists(__DIR__ . '/header.php')) {
    include __DIR__ . '/header.php';
}
?>

<div class="container">

<div class="card">
<h2>Cadastro de Turmas</h2>
<p>Use esta tela para criar, editar, ativar ou inativar turmas por curso.</p>

<?php if($msg): ?>
<div class="alert"><?=h($msg)?></div>
<?php endif; ?>
</div>

<div class="card">
<h3><?= $edit ? 'Editar turma' : 'Nova turma' ?></h3>

<form method="post">
<input type="hidden" name="id" value="<?=h($edit['id'] ?? '')?>">

<label>Curso</label>
<select name="curso_codigo" required>
<option value="">Selecione</option>

<?php foreach($cursos as $codigo=>$nome): ?>
<option value="<?=h($codigo)?>" <?= (($edit['curso_codigo'] ?? '') === $codigo) ? 'selected' : '' ?>>
<?=h($codigo)?> - <?=h($nome)?>
</option>
<?php endforeach; ?>

</select>

<label>Código da turma</label>
<input name="turma" required placeholder="Ex.: AUT-2026" value="<?=h($edit['turma'] ?? '')?>">

<label>Nome da turma</label>
<input name="nome_turma" value="<?=h($edit['nome_turma'] ?? '')?>">

<label>Ano letivo</label>
<input name="ano_letivo" value="<?=h($edit['ano_letivo'] ?? date('Y'))?>">

<label>Turno</label>
<select name="turno">
<?php
$turnoAtual = $edit['turno'] ?? '';
foreach(['Manhã','Tarde','Noite','Integral','Sábado'] as $turno):
?>
<option value="<?=h($turno)?>" <?= $turnoAtual===$turno?'selected':'' ?>>
<?=h($turno)?>
</option>
<?php endforeach; ?>
</select>

<label>Unidade</label>
<input name="unidade" value="<?=h($edit['unidade'] ?? '')?>">

<label>Professor responsável</label>
<input name="professor_responsavel" value="<?=h($edit['professor_responsavel'] ?? '')?>">

<label>Status</label>
<select name="status">
<?php
$statusAtual = $edit['status'] ?? 'ativa';

foreach(['ativa'=>'Ativa','inativa'=>'Inativa','concluida'=>'Concluída'] as $valor=>$rotulo):
?>
<option value="<?=h($valor)?>" <?= $statusAtual===$valor?'selected':'' ?>>
<?=h($rotulo)?>
</option>
<?php endforeach; ?>
</select>

<label>Observações</label>
<textarea name="observacoes" rows="3"><?=h($edit['observacoes'] ?? '')?></textarea>

<button class="secondary">Salvar turma</button>
</form>
</div>

<div class="card">
<h3>Turmas cadastradas</h3>

<form method="get">
<label>Filtrar por curso</label>
<select name="curso_codigo">
<option value="TODOS">Todos</option>

<?php foreach($cursos as $codigo=>$nome): ?>
<option value="<?=h($codigo)?>" <?= $filtroCurso===$codigo?'selected':'' ?>>
<?=h($codigo)?> - <?=h($nome)?>
</option>
<?php endforeach; ?>

</select>
<button>Filtrar</button>
</form>

<table>
<tr>
<th>Curso</th>
<th>Turma</th>
<th>Nome</th>
<th>Ano</th>
<th>Turno</th>
<th>Unidade</th>
<th>Professor</th>
<th>Alunos</th>
<th>Status</th>
<th>Ações</th>
</tr>

<?php while($t = $res->fetch_assoc()): ?>
<tr>
<td><?=h($t['curso_codigo'])?></td>
<td><?=h($t['turma'])?></td>
<td><?=h($t['nome_turma'])?></td>
<td><?=h($t['ano_letivo'])?></td>
<td><?=h($t['turno'])?></td>
<td><?=h($t['unidade'])?></td>
<td><?=h($t['professor_responsavel'])?></td>
<td><?=h($t['total_alunos'])?></td>
<td><?=h($t['status'])?></td>
<td>
<a href="?id=<?=$t['id']?>">editar</a>
|
<?php if($t['status']==='ativa'): ?>
<a onclick="return confirm('Inativar esta turma?')" href="?del=<?=$t['id']?>">inativar</a>
<?php else: ?>
<a href="?reativar=<?=$t['id']?>">reativar</a>
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>

</table>
</div>

</div>
</body>
</html>