<?php require_once '../config/db.php'; header('Content-Type: application/json');
$api_key=$_POST['api_key'] ?? $_GET['api_key'] ?? ''; if($api_key !== 'SENAI-IOT-123'){http_response_code(403); echo json_encode(['erro'=>'api_key invalida']); exit;}
$disp=$_POST['dispositivo'] ?? $_GET['dispositivo'] ?? 'ESP32-LAB'; $temp=floatval($_POST['temperatura'] ?? $_GET['temperatura'] ?? 0); $umid=floatval($_POST['umidade'] ?? $_GET['umidade'] ?? 0); $status=$_POST['status'] ?? $_GET['status'] ?? 'normal';
$pdo->prepare('INSERT INTO leituras_iot(dispositivo,temperatura,umidade,status,ip,criado_em) VALUES(?,?,?,?,?,NOW())')->execute([$disp,$temp,$umid,$status,$_SERVER['REMOTE_ADDR']]);
echo json_encode(['ok'=>true]);
?>
