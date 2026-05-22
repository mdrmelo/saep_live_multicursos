<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';

$token = $_POST['token'] ?? $_GET['token'] ?? '';
if ($token !== 'SENAI123') {
    http_response_code(401);
    echo json_encode(['erro'=>'token invalido']);
    exit;
}

$matricula = $_POST['matricula'] ?? $_GET['matricula'] ?? null;
$dispositivo = $_POST['dispositivo'] ?? $_GET['dispositivo'] ?? 'ESP32';
$temperatura = $_POST['temperatura'] ?? $_GET['temperatura'] ?? null;
$umidade = $_POST['umidade'] ?? $_GET['umidade'] ?? null;

$curso_codigo = null;
$turma = null;

if ($matricula) {
    $stmt = $pdo->prepare("SELECT curso_codigo,turma FROM usuarios WHERE matricula=? LIMIT 1");
    $stmt->execute([$matricula]);
    $u = $stmt->fetch();
    if ($u) {
        $curso_codigo = $u['curso_codigo'];
        $turma = $u['turma'];
    }
}

$stmt = $pdo->prepare("
INSERT INTO presencas_iot (matricula,dispositivo,curso_codigo,turma,temperatura,umidade,presenca)
VALUES (?,?,?,?,?,?,1)
");
$stmt->execute([$matricula,$dispositivo,$curso_codigo,$turma,$temperatura,$umidade]);

header('Content-Type: application/json');
echo json_encode(['ok'=>true,'matricula'=>$matricula,'curso_codigo'=>$curso_codigo,'turma'=>$turma]);
?>
