<?php
include 'check_login.php'; 
if (!isset($_SESSION['origem']) || $_SESSION['origem'] !== 'organizacao') {
    die("Acesso negado! Apenas organizações podem cadastrar médicos.");
}

include 'cabecalho.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-center">
        <div class="card shadow-lg p-4" style="max-width: 480px; width: 100%;">
            
            <a href="index.php" class="text-decoration-none mb-3 d-inline-block">← Voltar para o painel</a>

            <h2 class="text-center mb-4">Cadastro de Médico</h2>

            <form id="formCadastroMedico" action="processa_cadastro.php" method="POST">
                <input type="hidden" name="tipo" value="medico">

                <div class="mb-3">
                    <label for="nomeMedico" class="form-label">Nome</label>
                    <input type="text" class="form-control" id="nomeMedico" name="nome" placeholder="Digite o nome do médico" required>
                </div>

                <div class="mb-3">
                    <label for="emailMedico" class="form-label">Email</label>
                    <input type="email" class="form-control" id="emailMedico" name="email" placeholder="Digite o email" required>
                </div>

                <div class="mb-3">
                    <label for="crmMedico" class="form-label">CRM</label>
                    <input type="text" class="form-control" id="crmMedico" name="crm" placeholder="Digite o CRM" required>
                </div>

                <div class="mb-3">
                    <label for="telefoneMedico" class="form-label">Telefone</label>
                    <input type="text" class="form-control" id="telefoneMedico" name="telefone" placeholder="Digite o telefone">
                </div>

                <div class="mb-3">
                    <label for="senhaMedico" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="senhaMedico" name="senha" placeholder="Digite a senha" required>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-4">Cadastrar Médico</button>
                </div>

            </form>

        </div>
    </div>
</div>

<?php
include 'rodape.php';
?>
