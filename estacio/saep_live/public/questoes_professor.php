<?php
session_start(); require_once '../config/db.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['perfil']!=='professor'){ header('Location:index.php'); exit; }
include 'header.php';
$msg=''; $edit=null;
try{ $pdo->exec("ALTER TABLE questoes ADD COLUMN criado_por INT NULL"); }catch(Exception $e){}
if(isset($_GET['excluir'])){
  $id=(int)$_GET['excluir'];
  $pdo->prepare('DELETE FROM questoes WHERE id=?')->execute([$id]);
  echo '<div class="card"><p class="ok">Questão excluída.</p></div>';
}
if(isset($_GET['editar'])){
  $id=(int)$_GET['editar'];
  $st=$pdo->prepare('SELECT * FROM questoes WHERE id=?'); $st->execute([$id]); $edit=$st->fetch();
}
if($_SERVER['REQUEST_METHOD']==='POST'){
  $id=(int)($_POST['id'] ?? 0);
  $dados=[
    $_POST['curso_codigo'] ?? 'aut', $_POST['unidade_curricular'] ?? '', $_POST['capacidade'] ?? '', $_POST['subfuncao'] ?? '',
    $_POST['conhecimento'] ?? '', $_POST['nivel_bloom'] ?? 'Analisar', $_POST['dificuldade'] ?? 'Médio', $_POST['enunciado'] ?? '',
    $_POST['comando'] ?? '', $_POST['alt_A'] ?? '', $_POST['alt_B'] ?? '', $_POST['alt_C'] ?? '', $_POST['alt_D'] ?? '', $_POST['alt_E'] ?? '',
    $_POST['correta'] ?? 'A', $_POST['just_A'] ?? '', $_POST['just_B'] ?? '', $_POST['just_C'] ?? '', $_POST['just_D'] ?? '', $_POST['just_E'] ?? ''
  ];
  if($id>0){
    $dados[]=$id;
    $sql='UPDATE questoes SET curso_codigo=?, unidade_curricular=?, capacidade=?, subfuncao=?, conhecimento=?, nivel_bloom=?, dificuldade=?, enunciado=?, comando=?, alt_A=?, alt_B=?, alt_C=?, alt_D=?, alt_E=?, correta=?, just_A=?, just_B=?, just_C=?, just_D=?, just_E=? WHERE id=?';
    $pdo->prepare($sql)->execute($dados);
    $msg='Questão atualizada com sucesso.';
  }else{
    $dados[]=$_SESSION['user']['id'];
    $sql='INSERT INTO questoes(curso_codigo,unidade_curricular,capacidade,subfuncao,conhecimento,nivel_bloom,dificuldade,enunciado,comando,alt_A,alt_B,alt_C,alt_D,alt_E,correta,just_A,just_B,just_C,just_D,just_E,criado_por) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
    $pdo->prepare($sql)->execute($dados);
    $msg='Questão criada com sucesso.';
  }
  $edit=null;
}
$curso=$_GET['curso'] ?? ($edit['curso_codigo'] ?? 'aut');
$cursos=$pdo->query('SELECT codigo,nome FROM cursos ORDER BY nome')->fetchAll();
$st=$pdo->prepare('SELECT id,curso_codigo,unidade_curricular,conhecimento,dificuldade,enunciado,correta FROM questoes WHERE curso_codigo=? ORDER BY id DESC LIMIT 120');
$st->execute([$curso]); $lista=$st->fetchAll();
function val($edit,$k,$d=''){return htmlspecialchars($edit[$k] ?? $d);} 
?>
<div class="card"><h2>Banco de Questões do Professor</h2><p class="muted">Crie, edite e exclua suas próprias questões sem alterar as demais funcionalidades do sistema.</p><?php if($msg) echo '<p class="ok">'.htmlspecialchars($msg).'</p>'; ?></div>
<div class="card"><h3><?= $edit ? 'Editar questão' : 'Criar nova questão' ?></h3>
<form method="post">
<input type="hidden" name="id" value="<?=val($edit,'id')?>">
<div class="grid grid-2"><label>Curso<select name="curso_codigo"><?php foreach($cursos as $c){$sel=($c['codigo']==($edit['curso_codigo']??$curso))?' selected':''; echo '<option value="'.htmlspecialchars($c['codigo']).'"'.$sel.'>'.htmlspecialchars($c['nome']).'</option>'; } ?></select></label>
<label>Unidade Curricular<input name="unidade_curricular" value="<?=val($edit,'unidade_curricular','Sistemas Lógicos Programáveis')?>"></label></div>
<div class="grid grid-2"><label>Capacidade<input name="capacidade" value="<?=val($edit,'capacidade','Analisar solução técnica em automação industrial')?>"></label><label>Subfunção<input name="subfuncao" value="<?=val($edit,'subfuncao','Monitoramento, controle e integração de sistemas automatizados')?>"></label></div>
<div class="grid grid-3"><label>Conhecimento<input name="conhecimento" value="<?=val($edit,'conhecimento','CLP, sensores, acionamentos e instrumentação')?>"></label><label>Nível Bloom<select name="nivel_bloom"><option>Analisar</option><option>Aplicar</option><option>Avaliar</option></select></label><label>Dificuldade<select name="dificuldade"><option>Médio</option><option>Difícil</option><option>Fácil</option></select></label></div>
<label>Enunciado contextualizado<textarea name="enunciado" rows="5" required><?=val($edit,'enunciado')?></textarea></label>
<label>Comando<textarea name="comando" rows="2" required><?=val($edit,'comando','Qual decisão técnica atende melhor ao cenário apresentado?')?></textarea></label>
<div class="grid grid-2"><label>A<textarea name="alt_A" required><?=val($edit,'alt_A')?></textarea></label><label>B<textarea name="alt_B" required><?=val($edit,'alt_B')?></textarea></label><label>C<textarea name="alt_C" required><?=val($edit,'alt_C')?></textarea></label><label>D<textarea name="alt_D" required><?=val($edit,'alt_D')?></textarea></label><label>E<textarea name="alt_E" required><?=val($edit,'alt_E')?></textarea></label><label>Correta<select name="correta"><option>A</option><option>B</option><option>C</option><option>D</option><option>E</option></select></label></div>
<h3>Justificativas</h3>
<div class="grid grid-2"><label>Justificativa A<textarea name="just_A"><?=val($edit,'just_A')?></textarea></label><label>Justificativa B<textarea name="just_B"><?=val($edit,'just_B')?></textarea></label><label>Justificativa C<textarea name="just_C"><?=val($edit,'just_C')?></textarea></label><label>Justificativa D<textarea name="just_D"><?=val($edit,'just_D')?></textarea></label><label>Justificativa E<textarea name="just_E"><?=val($edit,'just_E')?></textarea></label></div>
<button>Salvar questão</button>
</form></div>
<div class="card"><h3>Questões cadastradas</h3><form method="get" class="inline-form"><label>Curso</label><select name="curso" onchange="this.form.submit()"><?php foreach($cursos as $c){$sel=$c['codigo']==$curso?' selected':''; echo '<option value="'.htmlspecialchars($c['codigo']).'"'.$sel.'>'.htmlspecialchars($c['nome']).'</option>'; } ?></select></form>
<table><tr><th>ID</th><th>Curso</th><th>UC</th><th>Conhecimento</th><th>Enunciado</th><th>Correta</th><th>Ações</th></tr>
<?php foreach($lista as $q): ?><tr><td><?=$q['id']?></td><td><?=htmlspecialchars($q['curso_codigo'])?></td><td><?=htmlspecialchars($q['unidade_curricular'])?></td><td><?=htmlspecialchars($q['conhecimento'])?></td><td><?=htmlspecialchars(mb_strimwidth($q['enunciado'],0,120,'...'))?></td><td><?=$q['correta']?></td><td><a href="?editar=<?=$q['id']?>&curso=<?=$curso?>">Editar</a> | <a href="?excluir=<?=$q['id']?>&curso=<?=$curso?>" onclick="return confirm('Excluir esta questão?')">Excluir</a></td></tr><?php endforeach; ?>
</table></div>
<?php include 'footer.php'; ?>
