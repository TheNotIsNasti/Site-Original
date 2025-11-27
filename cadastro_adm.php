<?php
include 'check_admin.php'; include 'cabecalho.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-center">
        <div class="card shadow-lg p-4" style="max-width: 480px; width: 100%;">
            
            <a href="admin_home.php" class="text-decoration-none mb-3 d-inline-block">← Voltar ao painel</a>

            <h2 class="text-center mb-4">Cadastro de Administrador</h2>

            <form id="formCadastroAdmin" action="processa_cadastro.php" method="POST">
                <input type="hidden" name="tipo" value="admin">

                <div class="mb-3">
                    <label for="usernameAdmin" class="form-label">Username</label>
                    <input type="text" class="form-control" id="usernameAdmin" name="username" required>
                </div>

                <div class="mb-3">
                    <label for="emailAdmin" class="form-label">Email</label>
                    <input type="email" class="form-control" id="emailAdmin" name="email" required>
                </div>

                <div class="mb-3">
                    <label for="senhaAdmin" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="senhaAdmin" name="senha" required>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-4">Cadastrar Administrador</button>
                </div>

            </form>

        </div>
    </div>
</div>

<?php
include 'rodape.php';
?>
