<?php
session_start();
include 'conexao.php';

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

// --- LOGIN USUÁRIO ---
$sql = $conn->prepare("SELECT *, 1 AS tipo FROM usuario WHERE email = ? LIMIT 1");
$sql->bind_param("s", $email);
$sql->execute();
$usuario = $sql->get_result()->fetch_assoc();

if ($usuario && password_verify($senha, $usuario['senha'])) {
    $_SESSION['logado'] = true;
    $_SESSION['tipo'] = 1;
    $_SESSION['dados'] = $usuario;
    header("Location: usuario_home.php");
    exit();
}

// --- LOGIN ADMIN ---
$sql = $conn->prepare("SELECT *, 4 AS tipo FROM admin WHERE email = ? LIMIT 1");
$sql->bind_param("s", $email);
$sql->execute();
$admin = $sql->get_result()->fetch_assoc();

if ($admin && password_verify($senha, $admin['senha'])) {
    $_SESSION['logado'] = true;
    $_SESSION['tipo'] = 4;
    $_SESSION['dados'] = $admin;
    header("Location: admin_home.php");
    exit();
}

// --- LOGIN MÉDICO (sem senha) ---
$sql = $conn->prepare("SELECT *, 3 AS tipo FROM medico WHERE email = ? LIMIT 1");
$sql->bind_param("s", $email);
$sql->execute();
$medico = $sql->get_result()->fetch_assoc();

if ($medico) {
    echo "Médico não possui senha cadastrada. Solicite ao administrador.";
    exit();
}

// --- LOGIN ORGANIZAÇÃO (sem senha) ---
$sql = $conn->prepare("SELECT *, 2 AS tipo FROM organizacao WHERE email_institucional = ? LIMIT 1");
$sql->bind_param("s", $email);
$sql->execute();
$org = $sql->get_result()->fetch_assoc();

if ($org) {
    echo "Organização não possui senha cadastrada. Solicite ao administrador.";
    exit();
}

// --- SE NÃO ENCONTRAR ---
echo "E-mail não encontrado!";
exit();
?>
