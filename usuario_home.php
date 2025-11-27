<?php
include 'check_usuario.php';
$u = $_SESSION['dados'];
?>
<h2>Bem-vindo, <?php echo $u['nome']; ?></h2>
<a href="perfil.php">Meu Perfil</a>
<a href="logout.php">Sair</a>
