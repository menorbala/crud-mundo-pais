<?php
$servername = "localhost";
$username = "crud_user";
$password = "crud_password";
$dbname = "bd_mundo";

// Criar conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Checar conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>
