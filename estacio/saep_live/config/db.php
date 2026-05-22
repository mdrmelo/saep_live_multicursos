<?php
/**
 * Conexão padrão do SAEP Live
 * Ajuste usuário, senha e nome do banco conforme seu XAMPP.
 */
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'saep_live';
$DB_PORT = 3306;

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

if ($conn->connect_error) {
    die('Erro de conexão com o banco de dados: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
?>
