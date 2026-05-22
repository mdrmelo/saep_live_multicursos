<?php session_start(); require_once '../config/db.php'; if(!isset($_SESSION['user'])){header('Location:index.php');exit;} include 'header.php';
$curso=$_SESSION['curso_codigo']; if(isset($_GET['curso'])) $curso=$_GET['curso'];
$stmt=$pdo->prepare('SELECT * FROM cursos WHERE codigo=?');$stmt->execute([$curso]);$c=$stmt->fetch();
$all=$pdo->query('SELECT codigo,nome FROM cursos ORDER BY nome')->fetchAll();
echo '<div class="card"><h2>Matriz Curricular</h2><form method="get" class="inline-form"><label>Curso</label><select name="curso" onchange="this.form.submit()">';
foreach($all as $row){$sel=$row['codigo']===$curso?' selected':''; echo '<option value="'.htmlspecialchars($row['codigo']).'"'.$sel.'>'.htmlspecialchars($row['nome']).'</option>';}
echo '</select></form></div>';
echo '<div class="card"><h2>'.htmlspecialchars($c['nome']).'</h2><p><strong>Competência geral:</strong> '.htmlspecialchars($c['competencia_geral']).'</p><p><strong>Eixo:</strong> '.htmlspecialchars($c['eixo']).' | <strong>Área:</strong> '.htmlspecialchars($c['area']).' | <strong>Carga horária:</strong> '.$c['carga_horaria'].'h</p></div>';
$stmt=$pdo->prepare('SELECT * FROM matriz_uc WHERE curso_codigo=? ORDER BY ano, modulo_ordem, id');$stmt->execute([$curso]);
echo '<div class="card"><table><tr><th>Ano</th><th>Módulo</th><th>Unidade Curricular</th><th>Carga</th></tr>';
foreach($stmt as $r){ echo '<tr><td>'.$r['ano'].'</td><td>'.htmlspecialchars($r['modulo']).'</td><td>'.htmlspecialchars($r['unidade_curricular']).'</td><td>'.$r['carga_horaria'].'h</td></tr>'; }
echo '</table></div>'; include 'footer.php'; ?>