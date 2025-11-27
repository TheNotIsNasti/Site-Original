<?php
include 'check_medico.php';
$m = $_SESSION['dados'];
?>
<h2>Dr(a). <?php echo $m['nome']; ?></h2>
CRM: <?php echo $m['crm']; ?><br>
<a href="logout.php">Sair</a>
