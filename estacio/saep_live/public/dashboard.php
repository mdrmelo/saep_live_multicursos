<?php session_start(); require_once '../config/db.php'; if(!isset($_SESSION['user'])){header('Location:index.php');exit;} include 'header.php';
$curso=$_SESSION['curso_codigo'];
$stmt=$pdo->prepare('SELECT * FROM cursos WHERE codigo=?');$stmt->execute([$curso]);$c=$stmt->fetch();
if($_SESSION['user']['perfil']==='professor'){
  $ativos=$pdo->query("SELECT COUNT(*) total FROM sessoes_online WHERE ultimo_ping > DATE_SUB(NOW(), INTERVAL 40 SECOND)")->fetch()['total'];
  $tentativas=$pdo->query("SELECT COUNT(*) total FROM tentativas WHERE DATE(inicio)=CURDATE()")->fetch()['total'];
  $media=$pdo->query("SELECT ROUND(AVG(nota),1) media FROM tentativas WHERE status='finalizada'")->fetch()['media'] ?? 0;
  echo '<div class="grid grid-4"><div class="card"><div class="muted">Alunos online</div><div class="kpi">'.$ativos.'</div></div><div class="card"><div class="muted">Simulados hoje</div><div class="kpi">'.$tentativas.'</div></div><div class="card"><div class="muted">Média geral</div><div class="kpi">'.$media.'</div></div><div class="card"><a class="btn" href="professor_live.php">Abrir painel ao vivo</a></div></div>';
} else {
  echo '<div class="card"><h2>Bem-vindo(a), '.htmlspecialchars($_SESSION['user']['nome']).'</h2><p>Curso selecionado: <strong>'.htmlspecialchars($c['nome']).'</strong></p><p class="muted">A prova será sorteada conforme a matriz curricular do curso marcado no login.</p><a class="btn btn-ok" href="prova.php">Iniciar simulado</a></div>';
}
include 'footer.php'; ?>
