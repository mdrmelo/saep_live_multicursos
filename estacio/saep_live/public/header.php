<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>SAEP Live Multicursos</title><link rel="stylesheet" href="style.css"></head><body>
<div class="topbar no-print"><div><strong>SAEP Live Multicursos</strong> <span class="muted">| IoT + Desenvolvimento de Sistemas + Automação Industrial</span></div><div>
<?php if(isset($_SESSION['user'])): ?>
<span><?=htmlspecialchars($_SESSION['user']['nome'])?></span>
<a href="dashboard.php">Painel</a>
<?php if($_SESSION['user']['perfil']==='professor'): ?><a href="professor_live.php">Ao vivo</a><a href="painel_pedagogico.php">Pedagógico</a><a href="questoes_professor.php">Questões</a><a href="selecionar_questoes.php">Escolher Questões</a><a href="provas_manuais.php">Provas Manuais</a><a href="turmas.php">Turmas</a><a href="ranking.php">Ranking</a><a href="importar_alunos.php">Importar</a><a href="relatorio_saep.php">Relatório SAEP</a><a href="relatorios.php">Relatórios</a><?php endif; ?>
<a href="matriz.php">Matriz</a><a href="funcoes.php">Funções</a><a href="logout.php">Sair</a>
<?php endif; ?>
</div></div><main class="container">
