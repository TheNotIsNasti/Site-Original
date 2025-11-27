<?php
include 'conexao.php';
session_start();

$tipo = $_POST['tipo'] ?? 'usuario';
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

if ($tipo === 'usuario') {
    $cpf = $_POST['cpf'] ?? '';
} elseif ($tipo === 'organizacao') {
    $nome_fantasia = $_POST['nome_fantasia'] ?? '';
    $cnpj_cpf = $_POST['cnpj_cpf'] ?? '';
    $tipo_org = $_POST['tipo_org'] ?? '';
} elseif ($tipo === 'admin') {
    if (!isset($_SESSION['id_login_tipo']) || $_SESSION['id_login_tipo'] != 3) {
        die("Acesso negado para criar administradores!");
    }
} else {
    die("Tipo inválido!");
}

$stmt = $conn->prepare("SELECT * FROM login WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows > 0) die("E-mail já cadastrado!");

$tipo_id = $tipo === 'usuario' ? 1 : ($tipo === 'organizacao' ? 4 : 3);
$stmt = $conn->prepare("INSERT INTO login (email, senha, id_login_tipo) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $email, $senha_hash, $tipo_id);
$stmt->execute();
$id_login = $stmt->insert_id;

if ($tipo === 'usuario') {
    $stmt2 = $conn->prepare("INSERT INTO usuario (id_login, nome, cpf, email) VALUES (?, ?, ?, ?)");
    $stmt2->bind_param("isss", $id_login, $nome, $cpf, $email);
    $stmt2->execute();
} elseif ($tipo === 'organizacao') {
    $stmt2 = $conn->prepare("INSERT INTO organizacao (id_login, nome_organizacao, nome_fantasia, cnpj_cpf, tipo, email_institucional) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt2->bind_param("isssss", $id_login, $nome, $nome_fantasia, $cnpj_cpf, $tipo_org, $email);
    $stmt2->execute();

    $_SESSION['logado'] = true;
    $_SESSION['id_login'] = $id_login;
    $_SESSION['id_login_tipo'] = 4;
    $_SESSION['dados'] = [
        'nome_organizacao' => $nome,
        'nome_fantasia' => $nome_fantasia,
        'email' => $email
    ];
} elseif ($tipo === 'admin') {
    $username = $nome;
    $stmt2 = $conn->prepare("INSERT INTO admin (id_login, username, email) VALUES (?, ?, ?)");
    $stmt2->bind_param("iss", $id_login, $username, $email);
    $stmt2->execute();
}

if ($tipo === 'usuario') header("Location: login.php");
elseif ($tipo === 'organizacao') header("Location: org_home.php");
else header("Location: admin_home.php");

exit();
