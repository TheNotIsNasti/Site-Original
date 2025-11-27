<?php
// Configurações de conexão com o banco de dados
$host = "localhost";    // Endereço do servidor MySQL
$usuario = "root";      // Nome de usuário do banco de dados
$senha = "";            // Senha do banco de dados
$banco = "bd_uds1";     // Nome do banco de dados

// Cria uma nova conexão com o banco de dados
$conn = new mysqli($host, $usuario, $senha, $banco);

// Verifica se houve erro na conexão
if ($conn->connect_error) {
    // Encerra a execução e exibe mensagem de erro em caso de falha
    die("Falha de conexão: " . $conn->connect_error);
}
?>