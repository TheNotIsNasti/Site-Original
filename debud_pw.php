<?php
include 'conexao.php';

$email = 'admin@healthwave.com';
$plain = 'danilo1502';

$stmt = $conn->prepare("SELECT senha FROM admin WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();

if (!$res) {
    echo "Admin não encontrado para o e-mail $email";
    exit;
}

$hash = $res['senha'];
echo "Hash armazenado: " . htmlentities($hash) . "<br>";
echo "Tamanho do hash: " . strlen($hash) . "<br>";

if (password_verify($plain, $hash)) {
    echo "<b>password_verify(): OK — a senha bate!</b>";
} else {
    echo "<b>password_verify(): FALHOU — senha não bate.</b>";
}
?>
