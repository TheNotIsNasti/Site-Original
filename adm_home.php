<?php
include 'check_admin.php';
$a = $_SESSION['dados'];
?>
<h2>Painel Administrativo</h2>
Administrador: <?php echo $a['username']; ?><br>
<a href="logout.php">Sair</a>
