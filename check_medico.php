<?php
include 'check_login.php';

if ($_SESSION['id_login_tipo'] != 2) {
    echo "Acesso negado ao painel do médico!";
    exit();
}
?>
