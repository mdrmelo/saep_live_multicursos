<?php
session_start();
require_once '../config/db.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['perfil']!=='professor'){
  header('Location:index.php'); exit;
}
$msg='';
$curso = $_GET['curso'] ?? ($_POST['curso_codigo'] ?? 'aut');
$uc = $_GET['unidade_curricular'] ?? 'Todas';

// cria tabelas auxiliares sem interferir nas tabelas existentes
$pdo->exec("CREATE TABLE IF NOT EXISTS provas_manuais(
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(180) NOT NULL,
  curso_codigo VARCHAR(10) NOT NULL,
  professor_id INT NOT NULL,
  total_questoes INT DEFAULT 0,
  ativa TINYINT DEFAULT 1,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
)");
$pdo->exec("CREATE TABLE IF NOT EXISTS prova_manual_questoes(
  prova_id INT NOT NULL,
  questao_id INT NOT NULL,
  ordem INT NOT NULL,
  PRIMARY KEY(prova_id,questao_id)
)");

if($_SERVER['REQUEST_METHOD']==='POST'){
  $ids = $_POST['questoes'] ?? [];
  $titulo = trim($_POST['titulo'] ?? 'Prova selecionada pelo professor');
  $cursoPost = $_POST['curso_codigo'] ?? 'aut';
  if(count($ids)>0){
    $pdo->beginTransaction();
    $stmt=$pdo->prepare("INSERT INTO provas_manuais(titulo,curso_codigo,professor_id,total_questoes) VALUES(?,?,?,?)");
    $stmt->execute([$titulo,$cursoPost,$_SESSION['user']['id'],count($ids)]);
    $pid=$pdo->lastInsertId();
    $ins=$pdo->prepare("INSERT INTO prova_manual_questoes(prova_id,questao_id,ordem) VALUES(?,?,?)");
    $ord=1;
    foreach($ids as $id){ $ins->execute([$pid,(int)$id,$ord++]); }
    $pdo->commit();
    $msg="Prova manual criada com sucesso. ID: ".$pid.". Use essa lista para aplicação dirigida ou impressão.";
    $curso=$cursoPost;
  } else {
    $msg='Selecione pelo menos uma questão.';
  }
}

$where='curso_codigo=?'; $params=[$curso];
if($uc !== 'Todas') { $where .= ' AND unidade_curricular=?'; $params[]=$uc; }
$stmt=$pdo->prepare("SELECT * FROM questoes WHERE $where ORDER BY id DESC LIMIT 250");
$stmt->execute($params);
$questoes=$stmt->fetchAll();
$cursos=$pdo->query("SELECT codigo,nome FROM cursos ORDER BY nome")->fetchAll();
$ucsStmt=$pdo->prepare("SELECT DISTINCT unidade_curricular FROM questoes WHERE curso_codigo=? ORDER BY unidade_curricular");
$ucsStmt->execute([$curso]);
$ucs=$ucsStmt->fetchAll();
include 'header.php';
?>
<div class="card"><h2>Escolher questões manualmente</h2>
<p>O professor pode filtrar por curso e unidade curricular, marcar as questões desejadas e montar uma prova manual sem alterar o fluxo automático já existente.</p>
<?php if($msg): ?><div class="alert"><?=htmlspecialchars($msg)?></div><?php endif; ?>
<form method="get" class="no-print">
<label>Curso</label><select name="curso">
<?php foreach($cursos as $c): ?><option value="<?=$c['codigo']?>" <?=$curso==$c['codigo']?'selected':''?>><?=htmlspecialchars($c['nome'])?></option><?php endforeach; ?>
</select>
<label>Unidade Curricular</label><select name="unidade_curricular"><option>Todas</option>
<?php foreach($ucs as $u): ?><option <?=$uc==$u['unidade_curricular']?'selected':''?>><?=htmlspecialchars($u['unidade_curricular'])?></option><?php endforeach; ?>
</select><button class="btn">Filtrar</button></form></div>
<form method="post">
<div class="card no-print"><label>Título da prova manual</label><input name="titulo" value="Prova selecionada pelo professor"><input type="hidden" name="curso_codigo" value="<?=htmlspecialchars($curso)?>"><button class="btn-ok">Criar prova com questões selecionadas</button></div>
<div class="card"><table><tr><th>Selecionar</th><th>ID</th><th>UC</th><th>Dificuldade</th><th>Enunciado</th><th>Correta</th></tr>
<?php foreach($questoes as $q): ?><tr><td><input type="checkbox" name="questoes[]" value="<?=$q['id']?>"></td><td><?=$q['id']?></td><td><?=htmlspecialchars($q['unidade_curricular'])?></td><td><?=htmlspecialchars($q['dificuldade'])?></td><td><strong><?=htmlspecialchars($q['enunciado'])?></strong><br><span class="tiny"><?=htmlspecialchars($q['comando'])?></span></td><td><?=htmlspecialchars($q['correta'])?></td></tr><?php endforeach; ?>
</table></div></form>
<?php include 'footer.php'; ?>
