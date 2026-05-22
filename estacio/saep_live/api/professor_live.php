<?php session_start(); require_once '../config/db.php'; header('Content-Type: application/json; charset=utf-8'); if(!isset($_SESSION['user']) || $_SESSION['user']['perfil']!=='professor') exit;
$online=$pdo->query("SELECT COUNT(*) total FROM sessoes_online WHERE ultimo_ping > DATE_SUB(NOW(), INTERVAL 40 SECOND)")->fetch()['total'];
$em=$pdo->query("SELECT COUNT(*) total FROM tentativas WHERE status='em_andamento'")->fetch()['total'];
$fin=$pdo->query("SELECT COUNT(*) total FROM tentativas WHERE status='finalizada'")->fetch()['total'];
$media=$pdo->query("SELECT ROUND(AVG(nota),1) media FROM tentativas WHERE status='finalizada'")->fetch()['media'];
$sql="SELECT u.nome,u.matricula,u.turma,c.nome curso,s.pagina,s.ultimo_ping,s.ip,t.id tentativa_id,t.status,t.respondidas,t.total_questoes,t.nota,(SELECT COUNT(*) FROM eventos_seguranca es WHERE es.usuario_id=u.id AND (es.tentativa_id=t.id OR t.id IS NULL)) eventos FROM sessoes_online s JOIN usuarios u ON u.id=s.usuario_id JOIN cursos c ON c.codigo=s.curso_codigo LEFT JOIN tentativas t ON t.id=s.tentativa_id WHERE s.ultimo_ping > DATE_SUB(NOW(), INTERVAL 5 MINUTE) ORDER BY s.ultimo_ping DESC";
echo json_encode(['kpi'=>['online'=>$online,'em_prova'=>$em,'finalizados'=>$fin,'media'=>$media],'alunos'=>$pdo->query($sql)->fetchAll()], JSON_UNESCAPED_UNICODE);
?>
