<?php
$host = '127.0.0.1'; // ou 'localhost' dependendo do seu ambiente
$user = 'root';
$password = ''; // senha dos note da proz aluno
$database = 'cadastro';

// Criando conexão
$conn = mysqli_connect($host, $user, $password, $database);
if (!$conn) {
    die("Erro na conexão: " . mysqli_connect_error());
}

?>