<?php
include 'cabecalho.php';
session_start();
include 'conexao.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['id_usuario'];

$sql = $conn->prepare("SELECT * FROM usuario WHERE id_usuario = ?");
$sql->bind_param("i", $id);
$sql->execute();
$usuario = $sql->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $data_nasc = $_POST['data_nasc'];

        if (!empty($data_nasc)) {
        $partes = explode("/", $data_nasc);
        if (count($partes) === 3) {
            $data_mysql = $partes[2] . "-" . $partes[1] . "-" . $partes[0];
        } else {
            $data_mysql = NULL;
        }
    } else {
        $data_mysql = NULL;
    }

    $update = $conn->prepare("
        UPDATE usuario 
        SET nome=?, telefone=?, data_nascimento=?
        WHERE id_usuario=?
    ");

    $update->bind_param("sssi", $nome, $telefone, $data_mysql, $id);
    $update->execute();

    header("Location: perfil.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil</title>
    <style>
        .is-invalid {
            border-color:             padding-right: calc(1.5em + 0.75rem);
            background-image: url("data:image/svg+xml,%3csvg xmlns='http:            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }
        .is-invalid:focus {
            border-color:             box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
        }
        .invalid-feedback {
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color:         }
    </style>
</head>

<div class="container py-5">
    <div class="card p-4 shadow-lg">
        <h2 class="mb-4">Editar Perfil</h2>

        <form method="POST">
            <label>Nome</label>
            <input type="text" name="nome" class="form-control mb-3" value="<?= $usuario['nome'] ?>">

            <label>Telefone</label>
            <input type="text" name="telefone" id="telefone" class="form-control mb-3" value="<?= $usuario['telefone'] ?>">

            <label>Data de Nascimento</label>
            <input type="text" name="data_nasc" id="data_nasc" class="form-control mb-1"
                value="<?= !empty($usuario['data_nascimento']) && $usuario['data_nascimento'] !== '0000-00-00'
                    ? date('d/m/Y', strtotime($usuario['data_nascimento'])) : '' ?>"
                placeholder="DD/MM/AAAA"
                maxlength="10">
            <div id="data_nasc_feedback" class="invalid-feedback">
                Por favor, insira uma data de nascimento válida (DD/MM/AAAA)
            </div>

            <button class="btn btn-success">Salvar</button>
        </form>
    </div>
</div>

<script>
document.getElementById('telefone').addEventListener('input', function(e) {
    let v = e.target.value.replace(/\D/g, '');
    if (v.length > 10)
        e.target.value = v.replace(/(\d{2})(\d{5})(\d{4}).*/, '($1) $2-$3');
    else
        e.target.value = v.replace(/(\d{2})(\d{4})(\d{0,4}).*/, '($1) $2-$3');
});

function validarData(data) {
    const regex = /^(0[1-9]|[12][0-9]|3[01])\/(0[1-9]|1[0-2])\/(19|20)\d{2}$/;
    if (!regex.test(data)) return false;
    
    const [dia, mes, ano] = data.split('/').map(Number);
    const dataObj = new Date(ano, mes - 1, dia);
    
    return dataObj.getDate() === dia && 
           dataObj.getMonth() === mes - 1 && 
           dataObj.getFullYear() === ano;
}

function toggleError(input, isValid) {
    const feedback = document.getElementById(input.id + '_feedback');
    if (isValid) {
        input.classList.remove('is-invalid');
        feedback.style.display = 'none';
    } else {
        input.classList.add('is-invalid');
        feedback.style.display = 'block';
    }
}

document.getElementById('data_nasc').addEventListener('input', function(e) {
    const input = e.target;
    let value = input.value.replace(/\D/g, '');
    
        if (value.length > 4) {
        value = value.replace(/(\d{2})(\d{2})(\d{0,4}).*/, '$1/$2/$3');
    } else if (value.length > 2) {
        value = value.replace(/(\d{2})(\d{0,2})/, '$1/$2');
    }
    
    input.value = value;
    
        if (value.length === 10) {
        const isValid = validarData(value);
        toggleError(input, isValid);
    } else if (value.length === 0) {
                toggleError(input, true);
    }
});

document.querySelector('form').addEventListener('submit', function(e) {
    const dataInput = document.getElementById('data_nasc');
    
        if (dataInput.value) {
        const isValid = validarData(dataInput.value);
        toggleError(dataInput, isValid);
        
        if (!isValid) {
            e.preventDefault();
            dataInput.focus();
            return false;
        }
    }
    
    return true;
});

document.getElementById('data_nasc').addEventListener('blur', function(e) {
    const input = e.target;
    if (input.value) {
        const isValid = validarData(input.value);
        toggleError(input, isValid);
    }
});
</script>
