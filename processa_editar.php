<?php
include 'conexao.php';
session_start();

$id = $_SESSION['id_usuario'];

$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$data_nascimento = $_POST['data_nascimento'];

if ($data_nascimento != "") {
    $partes = explode("/", $data_nascimento);
    $data_nascimento = $partes[2] . "-" . $partes[1] . "-" . $partes[0];
}

$cep = $_POST['cep'];
$logradouro = $_POST['logradouro'];
$numero = $_POST['numero'];
$bairro = $_POST['bairro'];
$cidade = $_POST['cidade'];
$estado = $_POST['estado'];

$busca = $conn->prepare("SELECT id_endereco FROM usuario WHERE id_usuario = ?");
$busca->bind_param("i", $id);
$busca->execute();
$end = $busca->get_result()->fetch_assoc();
$id_endereco = $end['id_endereco'];

$sql = $conn->prepare("
    UPDATE usuario SET 
    nome=?, email=?, telefone=?, data_nascimento=?
    WHERE id_usuario=?
");
$sql->bind_param("ssssi", $nome, $email, $telefone, $data_nascimento, $id);
$sql->execute();

$sqlE = $conn->prepare("
    UPDATE endereco SET 
    cep=?, logradouro=?, numero=?, bairro=?, cidade=?, estado=?
    WHERE id_endereco=?
");
$sqlE->bind_param("ssssssi", $cep, $logradouro, $numero, $bairro, $cidade, $estado, $id_endereco);
$sqlE->execute();

header("Location: perfil.php");
exit();
