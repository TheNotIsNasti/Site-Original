<?php
include 'conexao.php';
session_start();

if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

$sql = $conn->prepare("
    SELECT 
        u.id_usuario, u.nome, u.cpf, u.email, u.telefone, u.data_nascimento,
        e.cep AS end_cep,
        e.logradouro AS end_logradouro,
        e.numero AS end_numero,
        e.bairro AS end_bairro,
        e.regiao AS end_regiao,
        e.cidade AS end_cidade,
        e.estado AS end_estado
    FROM usuario u
    LEFT JOIN endereco e ON u.id_endereco = e.id_endereco
    WHERE u.id_usuario = ?
");

$sql->bind_param("i", $id_usuario);
$sql->execute();
$usuario = $sql->get_result()->fetch_assoc();

if ($usuario['data_nascimento'] != "0000-00-00" && $usuario['data_nascimento'] != "") {
    $data_formatada = date("d/m/Y", strtotime($usuario['data_nascimento']));
} else {
    $data_formatada = "Não informado";
}

include 'cabecalho.php';
?>

<div class="container py-5">
    <div class="card p-4 shadow" style="max-width:700px;margin:auto;">
        <h2 class="text-center mb-4">Meu Perfil</h2>

        <p><strong>Nome:</strong> <?= $usuario['nome'] ?></p>
        <p><strong>CPF:</strong> <?= $usuario['cpf'] ?></p>
        <p><strong>Email:</strong> <?= $usuario['email'] ?></p>
        <p><strong>Telefone:</strong> <?= $usuario['telefone'] ?></p>
        <p><strong>Data de Nascimento:</strong> <?= $data_formatada ?></p>

        <hr>

        <h4>Endereço</h4>
        <p><strong>CEP:</strong> <?= $usuario['end_cep'] ?></p>
        <p><strong>Logradouro:</strong> <?= $usuario['end_logradouro'] ?></p>
        <p><strong>Número:</strong> <?= $usuario['end_numero'] ?></p>
        <p><strong>Bairro:</strong> <?= $usuario['end_bairro'] ?></p>
        <p><strong>Região:</strong> <?= $usuario['end_regiao'] ?></p>
        <p><strong>Cidade:</strong> <?= $usuario['end_cidade'] ?></p>
        <p><strong>Estado:</strong> <?= $usuario['end_estado'] ?></p>

        <div class="mt-4">
            <a href="editar_perfil.php" class="btn btn-primary">Editar Perfil</a>
            <a href="alterar_senha.php" class="btn btn-warning">Alterar Senha</a>
            <a href="processa_logout.php" class="btn btn-danger">Sair</a>
        </div>
    </div>
</div>
