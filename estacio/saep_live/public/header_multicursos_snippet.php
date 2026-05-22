<?php
require_once __DIR__ . '/../config/helpers_multicursos.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
?>
<div class="curso-atual" style="padding:10px 14px;margin:10px 0;border-radius:10px;background:#eef5ff;border:1px solid #bfd7ff;">
    <strong>Curso selecionado:</strong>
    <?= htmlspecialchars($_SESSION['curso_nome'] ?? saep_curso_nome($_SESSION['curso_codigo'] ?? '')) ?>
</div>
