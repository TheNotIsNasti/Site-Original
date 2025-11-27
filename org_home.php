<?php
include 'check_login.php';

if ($_SESSION['id_login_tipo'] != 4) {
    die("Acesso negado!");
}

$o = $_SESSION['dados'];
include 'cabecalho.php';
?>

<h2>Bem-vindo, <?php echo $o['nome_organizacao']; ?></h2>

<p>Email: <?php echo $o['email']; ?></p>

<a href="cadastro_medico.php" class="btn btn-primary">Cadastrar Médico</a>
<a href="logout.php" class="btn btn-secondary">Sair</a>

<?php include 'rodape.php'; ?>
