<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: entrar.php");
    exit();
}

include 'cabecalho.php';
?>

<link rel="stylesheet" href="perfil.css">

<div class="container py-5">
    <div class="card p-4 shadow" style="max-width: 500px; margin: auto;">

        <h2 class="text-center mb-4">Alterar Senha</h2>

        <?php if (isset($_SESSION['erro'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['erro']; unset($_SESSION['erro']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['sucesso'])): ?>
            <div class="alert alert-success"><?= $_SESSION['sucesso']; unset($_SESSION['sucesso']); ?></div>
        <?php endif; ?>

        <form action="processa_alterar_senha.php" method="POST" onsubmit="return validarSenha()">

            <div class="mb-3">
                <label>Senha Atual</label>
                <input type="password" name="senha_atual" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Nova Senha (mínimo 6 caracteres)</label>
                <input type="password" name="nova_senha" id="nova_senha" class="form-control" minlength="6" required>
                <small class="text-muted">A senha deve ter no mínimo 6 caracteres</small>
            </div>

            <div class="mb-3">
                <label>Confirmar Nova Senha</label>
                <input type="password" name="confirmar_senha" id="confirmar_senha" class="form-control" minlength="6" required>
                <div id="erro-senha" class="text-danger d-none">As senhas não coincidem</div>
            </div>

            <div class="text-center">
                <button class="btn btn-success" type="submit">Alterar</button>
                <a href="perfil.php" class="btn btn-secondary">Cancelar</a>
            </div>

        </form>

    </div>
</div>

<!-- o campo de confirmar senha está sendo verificado antes que seja digitada, logo, a função validarSenha() é executada sem o campo ter sido preenchido e o erro não é exibido -->
<script>
document.getElementById('confirmar_senha').onchange = function() {
    validarSenha();
};
</script>

<script>
function validarSenha() {
    const senha = document.getElementById('nova_senha').value;
    const confirmar = document.getElementById('confirmar_senha').value;
    const erro = document.getElementById('erro-senha');
    
    if (senha !== confirmar) {
        erro.classList.remove('d-none');
        return false;
    }
    
    if (senha.length < 6) {
        alert('A senha deve ter no mínimo 6 caracteres');
        return false;
    }
    
    erro.classList.add('d-none');
    return true;
}
</script>

<?php include 'rodape.php'; ?>
