<?php session_start(); require_once '../config/db.php'; if(!isset($_SESSION['user'])){header('Location:index.php');exit;} include 'header.php';
$tid=intval($_GET['id'] ?? 0); $uid=$_SESSION['user']['id'];
$stmt=$pdo->prepare('SELECT t.*, u.nome, c.nome curso FROM tentativas t JOIN usuarios u ON u.id=t.usuario_id JOIN cursos c ON c.codigo=t.curso_codigo WHERE t.id=? AND (t.usuario_id=? OR ?="professor")');$stmt->execute([$tid,$uid,$_SESSION['user']['perfil']]);$t=$stmt->fetch(); if(!$t) die('Resultado não encontrado');
?>
<div class="card" id="relatorio"><h2>Relatório automático do simulado</h2><p><strong>Aluno:</strong> <?=htmlspecialchars($t['nome'])?><br><strong>Curso:</strong> <?=htmlspecialchars($t['curso'])?><br><strong>Nota:</strong> <?=$t['nota']?> | <strong>Acertos:</strong> <?=$t['acertos']?>/<?=$t['total_questoes']?><br><strong>Início:</strong> <?=$t['inicio']?> | <strong>Fim:</strong> <?=$t['fim']?></p><button class="no-print" onclick="gerarPDF()">Exportar PDF</button></div>
<div class="card"><h3>Gabarito comentado</h3><table><tr><th>#</th><th>Resposta</th><th>Gabarito</th><th>Comentário</th></tr>
<?php $qs=$pdo->prepare('SELECT tq.ordem,q.*,r.resposta,r.correta as acertou FROM tentativa_questoes tq JOIN questoes q ON q.id=tq.questao_id LEFT JOIN respostas r ON r.questao_id=q.id AND r.tentativa_id=tq.tentativa_id WHERE tq.tentativa_id=? ORDER BY tq.ordem');$qs->execute([$tid]); foreach($qs as $q){$just=$q['just_'.$q['correta']]; echo '<tr><td>'.$q['ordem'].'</td><td>'.htmlspecialchars($q['resposta'] ?? '-').'</td><td>'.$q['correta'].'</td><td>'.htmlspecialchars($just).'</td></tr>'; } ?>
</table></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script><script>
function gerarPDF(){ const {jsPDF}=window.jspdf; const doc=new jsPDF(); doc.text('Relatório SAEP',10,10); doc.text(document.getElementById('relatorio').innerText,10,22,{maxWidth:180}); doc.save('relatorio-saep.pdf'); }
</script>
<?php include 'footer.php'; ?>
