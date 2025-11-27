<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['logado'])) {
    header("Location: entrar.php");
    exit();
}

$id = $_SESSION['id_usuario'];

$senha_atual = $_POST['senha_atual'];
$nova_senha = $_POST['nova_senha'];
$confirmar = $_POST['confirmar_senha'];

if ($nova_senha !== $confirmar) {
    echo "As senhas não coincidem!";
    exit();
}

$sql = $conn->prepare("SELECT senha FROM usuario WHERE id_usuario = ?");
$sql->bind_param("i", $id);
$sql->execute();
$result = $sql->get_result();
$usuario = $result->fetch_assoc();

if (!password_verify($senha_atual, $usuario['senha'])) {
    echo "Senha atual incorreta!";
    exit();
}

$hash = password_hash($nova_senha, PASSWORD_DEFAULT);

$sql2 = $conn->prepare("UPDATE usuario SET senha = ? WHERE id_usuario = ?");
$sql2->bind_param("si", $hash, $id);

if ($sql2->execute()) {
    header("Location: perfil.php");
    exit();
} else {
    echo "Erro ao atualizar senha!";
}
