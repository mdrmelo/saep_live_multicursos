<?php
session_start();

require_once("../config/db.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Método inválido");
}

$login = trim($_POST['login'] ?? '');
$senha = md5(trim($_POST['senha'] ?? ''));
$curso = trim($_POST['curso_codigo'] ?? '');

$sql = "SELECT * FROM usuarios
        WHERE login = ?
        AND senha_hash = ?
        AND status = 'ativo'
        LIMIT 1";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro ao preparar consulta SQL: " . $conn->error);
}

$stmt->bind_param("ss", $login, $senha);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $usuario = $result->fetch_assoc();

    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];
    $_SESSION['perfil'] = $usuario['perfil'];
    $_SESSION['curso_codigo'] = $curso;

    header("Location: ../dashboard.php");
    exit;

} else {
    echo "Usuário ou senha inválidos.";
}
?>