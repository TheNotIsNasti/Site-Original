<?php
include 'conexao.php';

$email = 'admin@healthwave.com';
$senha = 'danilo1502';

$stmt = $conn->prepare("SELECT senha FROM admin WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();

if (password_verify($senha, $res['senha'])) {
    echo "Senha correta!";
} else {
    echo "Senha incorreta!";
}
?>
