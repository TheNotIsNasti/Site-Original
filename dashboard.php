<?php
include 'auth.php';
include 'cabecalho.php';

echo "<h2>Bem-vindo, {$_SESSION['nome']}</h2>";

switch($_SESSION['origem']) {
    case 'usuario':
        include 'dashboard_usuario.php';
        break;

    case 'medico':
        include 'dashboard_medico.php';
        break;

    case 'organizacao':
        include 'dashboard_org.php';
        break;
}

include 'rodape.php';
