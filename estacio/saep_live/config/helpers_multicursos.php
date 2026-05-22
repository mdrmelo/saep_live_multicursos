<?php
function saep_cursos(): array {
    $arquivo = __DIR__ . '/cursos.php';
    return file_exists($arquivo) ? require $arquivo : [];
}

function saep_curso_valido(string $codigo): bool {
    $cursos = saep_cursos();
    return isset($cursos[$codigo]) && !empty($cursos[$codigo]['ativo']);
}

function saep_curso_nome(?string $codigo): string {
    if (!$codigo) return 'Curso não selecionado';
    $cursos = saep_cursos();
    return $cursos[$codigo]['nome'] ?? $codigo;
}

function saep_exigir_login(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (empty($_SESSION['usuario_id']) || empty($_SESSION['curso_codigo'])) {
        header('Location: index.php?erro=login');
        exit;
    }
}

function saep_curso_atual(): string {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    return $_SESSION['curso_codigo'] ?? '';
}
