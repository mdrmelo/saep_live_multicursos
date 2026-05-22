<?php
session_start(); require_once '../config/db.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['perfil']!=='professor'){header('Location:index.php');exit;}
$pdo->exec("CREATE TABLE IF NOT EXISTS provas_manuais(id INT AUTO_INCREMENT PRIMARY KEY,titulo VARCHAR(180),curso_codigo VARCHAR(10),professor_id INT,total_questoes INT,ativa TINYINT DEFAULT 1,criado_em DATETIME DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("CREATE TABLE IF NOT EXISTS prova_manual_questoes(prova_id INT,questao_id INT,ordem INT,PRIMARY KEY(prova_id,questao_id))");
$provas=$pdo->query("SELECT pm.*, c.nome curso FROM provas_manuais pm LEFT JOIN cursos c ON c.codigo=pm.curso_codigo ORDER BY pm.id DESC")->fetchAll();
include 'header.php';
?>
<div class="card"><h2>Provas manuais criadas</h2><table><tr><th>ID</th><th>Título</th><th>Curso</th><th>Questões</th><th>Data</th></tr><?php foreach($provas as $p): ?><tr><td><?=$p['id']?></td><td><?=htmlspecialchars($p['titulo'])?></td><td><?=htmlspecialchars($p['curso'])?></td><td><?=$p['total_questoes']?></td><td><?=$p['criado_em']?></td></tr><?php endforeach; ?></table></div>
<?php include 'footer.php'; ?>
