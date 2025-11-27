<?php
include 'check_login.php';

if ($_SESSION['id_login_tipo'] != 1) {
    echo "Acesso negado!";
    exit();
}
?>
