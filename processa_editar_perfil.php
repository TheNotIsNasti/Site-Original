<?php
include 'conexao.php';
session_start();

$id_usuario = $_SESSION['id_usuario'];

$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$data_nascimento = $_POST['data_nascimento'];

$cep = $_POST['cep'];
$logradouro = $_POST['logradouro'];
$numero = $_POST['numero'];
$bairro = $_POST['bairro'];
$regiao = $_POST['regiao'];
$cidade = $_POST['cidade'];
$estado = $_POST['estado'];

$sql = $conn->prepare("SELECT id_endereco FROM usuario WHERE id_usuario = ?");
$sql->bind_param("i", $id_usuario);
$sql->execute();
$result = $sql->get_result()->fetch_assoc();

$id_endereco = $result['id_endereco'];

if ($id_endereco) {
        $sql = $conn->prepare("
        UPDATE endereco 
        SET cep=?, logradouro=?, numero=?, bairro=?, regiao=?, cidade=?, estado=?
        WHERE id_endereco=?
    ");
    $sql->bind_param("sssssssi", $cep, $logradouro, $numero, $bairro, $regiao, $cidade, $estado, $id_endereco);
    $sql->execute();
} else {
        $sql = $conn->prepare("
        INSERT INTO endereco (cep, logradouro, numero, bairro, regiao, cidade, estado)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $sql->bind_param("sssssss", $cep, $logradouro, $numero, $bairro, $regiao, $cidade, $estado);
    $sql->execute();

    $novo_endereco = $conn->insert_id;

        $sql = $conn->prepare("UPDATE usuario SET id_endereco = ? WHERE id_usuario = ?");
    $sql->bind_param("ii", $novo_endereco, $id_usuario);
    $sql->execute();
}

$sql = $conn->prepare("
    UPDATE usuario 
    SET nome=?, telefone=?, data_nascimento=?
    WHERE id_usuario=?
");
$sql->bind_param("sssi", $nome, $telefone, $data_nascimento, $id_usuario);
$sql->execute();

$_SESSION['nome'] = $nome;

header("Location: perfil.php");
exit();
?>
