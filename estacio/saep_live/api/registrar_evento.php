<?php
session_start(); require_once '../config/db.php'; header('Content-Type: application/json; charset=utf-8');
if(!isset($_SESSION['user'])){ http_response_code(403); echo json_encode(['ok'=>false]); exit; }
$uid = $_SESSION['user']['id'];
$tid = intval($_POST['tentativa_id'] ?? 0);
$tipo = substr(trim($_POST['tipo'] ?? 'evento'),0,60);
$detalhe = substr(trim($_POST['detalhe'] ?? ''),0,255);
$pdo->prepare('INSERT INTO eventos_seguranca(tentativa_id,usuario_id,tipo,detalhe,ip,criado_em) VALUES(?,?,?,?,?,NOW())')->execute([$tid ?: null,$uid,$tipo,$detalhe,$_SERVER['REMOTE_ADDR']]);
$st=$pdo->prepare('SELECT COUNT(*) total FROM eventos_seguranca WHERE usuario_id=? AND tentativa_id=?');
$st->execute([$uid,$tid]);
echo json_encode(['ok'=>true,'total_eventos'=>(int)$st->fetch()['total']], JSON_UNESCAPED_UNICODE);
?>
