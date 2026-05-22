<?php
session_start();
$cursos = require __DIR__ . '/../config/cursos.php';
$erro = $_GET['erro'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAEP Live Multicursos - Login</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-wrap{max-width:460px;margin:7vh auto;background:#fff;border-radius:16px;padding:28px;box-shadow:0 10px 30px rgba(0,0,0,.12)}
        .login-wrap h1{margin:0 0 8px;font-size:28px}.login-wrap p{margin-top:0;color:#555}
        .campo{margin:14px 0}.campo label{display:block;font-weight:700;margin-bottom:6px}.campo input,.campo select{width:100%;padding:12px;border:1px solid #ccc;border-radius:10px;font-size:16px;box-sizing:border-box}
        .btn-login{width:100%;border:0;border-radius:10px;padding:13px;font-size:16px;font-weight:700;background:#0b63ce;color:#fff;cursor:pointer}.btn-login:hover{filter:brightness(.95)}
        .erro{background:#ffe8e8;color:#8b0000;border:1px solid #ffb0b0;padding:10px;border-radius:8px;margin:12px 0}.nota{font-size:13px;color:#666;margin-top:12px}
    </style>
</head>
<body>
<div class="login-wrap">
    <h1>SAEP Live</h1>
    <p>Selecione o curso e entre no sistema.</p>

    <?php if ($erro): ?>
        <div class="erro">Não foi possível entrar. Verifique matrícula, senha e curso selecionado.</div>
    <?php endif; ?>

    <form method="post" action="../api/login.php" autocomplete="off">
        <div class="campo">
            <label for="curso_codigo">Curso</label>
            <select name="curso_codigo" id="curso_codigo" required>
                <option value="">Selecione o curso</option>
                <?php foreach ($cursos as $codigo => $curso): ?>
                    <?php if (!empty($curso['ativo'])): ?>
                        <option value="<?= htmlspecialchars($codigo) ?>"><?= htmlspecialchars($curso['nome']) ?></option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="matricula">Matrícula</label>
            <input type="text" name="matricula" id="matricula" required placeholder="Digite sua matrícula">
        </div>
        <div class="campo">
            <label for="senha">Senha</label>
            <input type="password" name="senha" id="senha" required placeholder="Digite sua senha">
        </div>
        <button class="btn-login" type="submit">Entrar</button>
    </form>
    <div class="nota">As questões, turmas, relatórios e resultados serão filtrados pelo curso selecionado.</div>
</div>
</body>
</html>
