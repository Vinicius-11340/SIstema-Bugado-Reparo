<?php
$host = "localhost";
$user = "root";
$pass = "root";
$db   = "manutencao";

$conn = mysqli_connect($server, $user, $pass, $db);

if (!$conn) {
    die("Erro na conexão: " . mysqli_connect_error());
}
?>