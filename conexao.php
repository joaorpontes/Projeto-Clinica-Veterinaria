<?php
// Configurações do servidor local
$host = "localhost"; // o servidor do XAMPP
$usuario = "root";   // usuário padrão do XAMPP
$senha = "";         // senha vazia por padrão
$banco = "clinica_veterinaria"; // nome do banco que criamos

// Criar a conexão
$conn = new mysqli($host, $usuario, $senha, $banco);

// Verificar se deu certo
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>