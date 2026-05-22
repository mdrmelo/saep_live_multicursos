<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_login();
if (!is_professor()) die('Acesso restrito.');

$msg = '';

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['arquivo'])) {
    $tmp = $_FILES['arquivo']['tmp_name'];
    $sep = $_POST['separador'] ?? ';';
    $handle = fopen($tmp, 'r');
    $count = 0;

    if ($handle) {
        $header = fgetcsv($handle, 0, $sep);
        while(($row = fgetcsv($handle, 0, $sep)) !== false) {
            if (count($row) < 5) continue;

            $matricula = trim($row[0]);
            $nome = trim($row[1]);
            $email = trim($row[2] ?: strtolower($matricula).'@aluno.local');
            $curso_codigo = trim($row[3]);
            $turma = trim($row[4]);
            $senha_hash = password_hash(trim($row[5] ?? '123456'), PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO usuarios (nome,email,matricula,turma,senha_hash,perfil,curso_codigo,ativo)
                VALUES (?,?,?,?,?,'aluno',?,1)
                ON DUPLICATE KEY UPDATE
                nome=VALUES(nome), email=VALUES(email), turma=VALUES(turma), curso_codigo=VALUES(curso_codigo), ativo=1
            ");
            $stmt->execute([$nome,$email,$matricula,$turma,$senha_hash,$curso_codigo]);
            $count++;
        }
        fclose($handle);
    }
    $msg = "$count alunos importados/atualizados.";
}
?>
<!doctype html>
<html lang="pt-br">
<head><meta charset="utf-8"><title>Importar alunos</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include __DIR__ . '/header.php'; ?>
<div class="container">
<div class="card">
<h2>Importação Excel/CSV</h2>
<?php if($msg): ?><div class="alert"><?=h($msg)?></div><?php endif; ?>
<p>Salve a planilha como CSV e use o formato:</p>
<pre>matricula;nome;email;curso_codigo;turma;senha</pre>
<form method="post" enctype="multipart/form-data">
<label>Arquivo CSV</label><input type="file" name="arquivo" accept=".csv" required>
<label>Separador</label>
<select name="separador"><option value=";">Ponto e vírgula (;)</option><option value=",">Vírgula (,)</option></select>
<button>Importar alunos</button>
</form>
</div>
</div>
</body>
</html>
