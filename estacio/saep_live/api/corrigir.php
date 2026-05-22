<?php session_start(); require_once '../config/db.php'; if(!isset($_SESSION['user'])){header('Location:../public/index.php');exit;}
$tid=intval($_POST['tentativa_id'] ?? 0); $resps=$_POST['q'] ?? []; $uid=$_SESSION['user']['id'];
$stmt=$pdo->prepare('SELECT q.* FROM tentativa_questoes tq JOIN questoes q ON q.id=tq.questao_id WHERE tq.tentativa_id=?');$stmt->execute([$tid]);
$total=0;$acertos=0;$respondidas=0;
foreach($stmt as $q){$total++; $r=$resps[$q['id']] ?? null; if($r) $respondidas++; $ok=($r===$q['correta']); if($ok) $acertos++; $pdo->prepare('REPLACE INTO respostas(tentativa_id,questao_id,resposta,correta) VALUES(?,?,?,?)')->execute([$tid,$q['id'],$r,$ok?1:0]);}
$nota = $total ? round($acertos/$total*100,1) : 0;
$pdo->prepare("UPDATE tentativas SET fim=NOW(),status='finalizada',respondidas=?,acertos=?,nota=? WHERE id=? AND usuario_id=?")->execute([$respondidas,$acertos,$nota,$tid,$uid]);
header('Location: ../public/resultado.php?id='.$tid);
?>
