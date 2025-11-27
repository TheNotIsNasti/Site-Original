<?php
session_start();
include 'cabecalho.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-center">
        <div class="card shadow-lg p-4" style="max-width: 650px; width: 100%;">
            
            <a href="index.php" class="text-decoration-none mb-3 d-inline-block">← Voltar para a página inicial</a>

            <h2 class="text-center mb-4">Cadastro</h2>

            <form action="processa_cadastro.php" method="POST">
                
                <div class="mb-3">
                    <label for="tipoCadastro" class="form-label">Tipo de Cadastro</label>
                    <select class="form-select" id="tipoCadastro" name="tipo" required>
                        <option value="">Selecione...</option>
                        <option value="usuario">Usuário</option>
                        <option value="organizacao">Organização</option>
                        <?php
                                                if (isset($_SESSION['id_login_tipo']) && $_SESSION['id_login_tipo'] == 3) {
                            echo '<option value="admin">Administrador</option>';
                        }
                        ?>
                    </select>
                </div>

                <!-- Campos comuns -->
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" class="form-control" id="nome" name="nome" placeholder="Digite seu nome" required>
                </div>

                <div class="mb-3" id="campoEmail">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Digite seu email" required>
                </div>

                <div class="mb-3" id="campoSenha">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="senha" name="senha" placeholder="Digite sua senha" required>
                </div>

                <!-- Campos usuário -->
                <div class="mb-3" id="campoCPF" style="display:none;">
                    <label for="cpf" class="form-label">CPF</label>
                    <input type="text" class="form-control" id="cpf" name="cpf" placeholder="Digite seu CPF" maxlength="14">
                </div>

                <!-- Campos organização -->
                <div id="camposOrganizacao" style="display:none;">
                    <div class="mb-3">
                        <label for="nome_fantasia" class="form-label">Nome Fantasia</label>
                        <input type="text" class="form-control" id="nome_fantasia" name="nome_fantasia" placeholder="Nome fantasia">
                    </div>

                    <div class="mb-3">
                        <label for="cnpj_cpf" class="form-label">CNPJ / CPF</label>
                        <input type="text" class="form-control" id="cnpj_cpf" name="cnpj_cpf" placeholder="Digite o CNPJ ou CPF">
                    </div>

                    <div class="mb-3">
                        <label for="tipo_org" class="form-label">Tipo de Organização</label>
                        <select class="form-select" id="tipo_org" name="tipo_org">
                            <option value="">Selecione...</option>
                            <option value="UBS">UBS</option>
                            <option value="Hospital">Hospital</option>
                            <option value="PSF">PSF</option>
                        </select>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" class="form-check-input" id="checkTermos" required>
                    <label class="form-check-label" for="checkTermos">Aceito os Termos de Serviço</label>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-4">Cadastrar</button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
document.getElementById('tipoCadastro').addEventListener('change', function() {
    const tipo = this.value;
    document.getElementById('campoCPF').style.display = tipo === 'usuario' ? 'block' : 'none';
    document.getElementById('camposOrganizacao').style.display = tipo === 'organizacao' ? 'block' : 'none';
});
</script>

<?php
include 'rodape.php';
?>
