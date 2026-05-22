<?php session_start(); require_once '../config/db.php'; if(!isset($_SESSION['user'])){header('Location:index.php');exit;} include 'header.php';
$curso=$_GET['curso'] ?? ($_SESSION['curso_codigo'] ?? 'iot');
$all=$pdo->query('SELECT codigo,nome FROM cursos ORDER BY nome')->fetchAll();
echo '<div class="card"><h2>Funções / Unidades de Competência por Curso</h2><form method="get" class="inline-form"><label>Curso</label><select name="curso" onchange="this.form.submit()">';
foreach($all as $row){$sel=$row['codigo']===$curso?' selected':''; echo '<option value="'.htmlspecialchars($row['codigo']).'"'.$sel.'>'.htmlspecialchars($row['nome']).'</option>';}
echo '</select></form><p class="muted">Esta tela separa as funções do curso de IoT e do curso de Desenvolvimento de Sistemas para orientar a geração e análise das questões.</p></div>';
$stmt=$pdo->prepare('SELECT * FROM funcoes_competencia WHERE curso_codigo=? ORDER BY ordem');
try{$stmt->execute([$curso]); $rows=$stmt->fetchAll();}catch(Exception $e){$rows=[];}
if(!$rows){ echo '<div class="card"><p>Nenhuma função cadastrada. Execute o patch SQL da pasta database.</p></div>'; include 'footer.php'; exit; }
echo '<div class="card"><table><tr><th>Função / UC</th><th>Descrição</th><th>Elementos de Competência</th><th>Referência da Matriz</th></tr>';
foreach($rows as $r){ echo '<tr><td><strong>'.htmlspecialchars($r['titulo']).'</strong></td><td>'.htmlspecialchars($r['descricao']).'</td><td>'.nl2br(htmlspecialchars($r['elementos'])).'</td><td>'.htmlspecialchars($r['referencia']).'</td></tr>'; }
echo '</table></div>'; include 'footer.php'; ?>