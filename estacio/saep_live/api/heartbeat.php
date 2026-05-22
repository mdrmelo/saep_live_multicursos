<?php session_start(); require_once '../config/db.php'; if(!isset($_SESSION['user'])) exit;
$uid=$_SESSION['user']['id']; $curso=$_SESSION['curso_codigo']; $pagina=$_POST['pagina'] ?? 'dashboard'; $tid=$_POST['tentativa_id'] ?? null; $resp=intval($_POST['respondidas'] ?? 0);
$pdo->prepare("REPLACE INTO sessoes_online(usuario_id,curso_codigo,pagina,tentativa_id,ultimo_ping,ip) VALUES(?,?,?,?,NOW(),?)")->execute([$uid,$curso,$pagina,$tid,$_SERVER['REMOTE_ADDR']]);
if($tid){$pdo->prepare('UPDATE tentativas SET respondidas=? WHERE id=? AND usuario_id=? AND status="em_andamento"')->execute([$resp,$tid,$uid]);}
echo json_encode(['ok'=>true]);
?>
