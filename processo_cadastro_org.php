<?php
include 'conexao.php';
session_start();

$nome = $_POST['nome_organizacao'] ?? '';
$nome_fantasia = $_POST['nome_fantasia'] ?? '';
$cnpj_cpf = $_POST['cnpj_cpf'] ?? '';
$tipo_org = $_POST['tipo'] ?? '';
$horario = $_POST['horario_funcionamento'] ?? '';
$endereco = $_POST['endereco'] ?? '';
$cidade = $_POST['cidade'] ?? '';
$estado = $_POST['estado'] ?? '';
$cep = $_POST['cep'] ?? '';
$telefone_principal = $_POST['telefone_principal'] ?? '';
$telefone_secundario = $_POST['telefone_secundario'] ?? '';
$email = $_POST['email_institucional'] ?? '';
$senha = $_POST['senha'] ?? '';
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

$stmt = $conn->prepare("SELECT * FROM login WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows > 0) {
    die("E-mail já cadastrado!");
}

$stmt = $conn->prepare("INSERT INTO login (email, senha, id_login_tipo) VALUES (?, ?, 4)");
$stmt->bind_param("ss", $email, $senha_hash);
$stmt->execute();
$id_login = $stmt->insert_id;

$stmt2 = $conn->prepare("INSERT INTO organizacao (id_login, nome_organizacao, nome_fantasia, cnpj_cpf, tipo, horario_funcionamento, endereco, cidade, estado, cep, telefone_principal, telefone_secundario, email_institucional) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt2->bind_param("issssssssssss", $id_login, $nome, $nome_fantasia, $cnpj_cpf, $tipo_org, $horario, $endereco, $cidade, $estado, $cep, $telefone_principal, $telefone_secundario, $email);
$stmt2->execute();

$_SESSION['logado'] = true;
$_SESSION['id_login'] = $id_login;
$_SESSION['id_login_tipo'] = 4; $_SESSION['dados'] = [
    'nome_organizacao' => $nome,
    'nome_fantasia' => $nome_fantasia,
    'email' => $email
];

header("Location: org_home.php");
exit();
