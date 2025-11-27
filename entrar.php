<?php
$pagina_atual = 'login';
include 'cabecalho.php';
?>

<link rel="stylesheet" href="entrar.css">

<div class="cadastro-container-global">
    <div class="cadastro-card-global shadow-lg">

        <a href="index.php" class="voltar">← Voltar para a página inicial</a>
        <br><br>

        <h2 class="cadastro-title-global text-center mb-4">Login</h2>

        <?php
                if (isset($_GET['erro']) && $_GET['erro'] == '1') {
            echo '<div class="alert alert-danger text-center">Email ou senha incorretos.</div>';
        }
        ?>

        <form class="cadastro-form-global" action="processa_login.php" method="POST">

            <div class="mb-3">
                <label for="emailUsuario" class="form-label cadastro-label-global">Email</label>
                <input type="email" class="form-control cadastro-input-global" id="emailUsuario" name="email" placeholder="Digite seu email" required>
            </div>

            <div class="mb-3">
                <label for="senhaUsuario" class="form-label cadastro-label-global">Senha</label>
                <input type="password" class="form-control cadastro-input-global" id="senhaUsuario" name="senha" placeholder="Digite sua senha" required>
            </div>

            <div class="senhas d-flex justify-content-between">
                <a href="esqueceu_senha.php" class="form-text" style="color: blue;">Esqueceu a senha?</a>
                <a href="cadastrar.php" class="form-text" style="color: blue;">Não possui conta? Cadastre-se</a>
            </div>

            <div class="mb-3 form-check mt-3">
                <input type="checkbox" class="form-check-input" id="Check1" name="manter_conectado">
                <label class="form-check-label" for="Check1">Manter conectado</label>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary cadastro-btn-global">Entrar</button>
            </div>

        </form>
    </div>
</div>

<?php include 'rodape.php'; ?>
