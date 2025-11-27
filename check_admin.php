<?php
include 'check_login.php';

if ($_SESSION['id_login_tipo'] != 3) {
    echo "Acesso negado ao painel administrativo!";
    exit();
}
?>
