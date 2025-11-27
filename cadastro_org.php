<?php
include 'cabecalho.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-center">
        <div class="card shadow-lg p-4" style="max-width: 650px; width: 100%;">

            <a href="index.php" class="text-decoration-none mb-3 d-inline-block">← Voltar para a página inicial</a>

            <h2 class="text-center mb-4">Cadastro de Organização</h2>

            <form action="processa_cadastro_org.php" method="POST">
                
                <div class="mb-3">
                    <label for="nomeOrganizacao" class="form-label">Nome da Organização</label>
                    <input type="text" class="form-control" id="nomeOrganizacao" name="nome_organizacao" placeholder="Nome completo da organização" required>
                </div>

                <div class="mb-3">
                    <label for="nomeFantasia" class="form-label">Nome Fantasia</label>
                    <input type="text" class="form-control" id="nomeFantasia" name="nome_fantasia" placeholder="Nome fantasia (opcional)">
                </div>

                <div class="mb-3">
                    <label for="cnpj" class="form-label">CNPJ / CPF</label>
                    <input type="text" class="form-control" id="cnpj" name="cnpj_cpf" placeholder="Digite o CNPJ ou CPF" required>
                </div>

                <div class="mb-3">
                    <label for="tipo" class="form-label">Tipo de Organização</label>
                    <select class="form-select" id="tipo" name="tipo" required>
                        <option value="">Selecione...</option>
                        <option value="UBS">UBS</option>
                        <option value="Hospital">Hospital</option>
                        <option value="PSF">PSF</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="horario" class="form-label">Horário de Funcionamento</label>
                    <input type="text" class="form-control" id="horario" name="horario_funcionamento" placeholder="Ex: Seg a Sex, 8h às 17h">
                </div>

                <h5 class="mt-4">Endereço</h5>

                <div class="mb-3">
                    <label for="endereco" class="form-label">Endereço</label>
                    <input type="text" class="form-control" id="endereco" name="endereco" placeholder="Rua, número, bairro" required>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="cidade" class="form-label">Cidade</label>
                        <input type="text" class="form-control" id="cidade" name="cidade" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="estado" class="form-label">Estado</label>
                        <input type="text" class="form-control" id="estado" name="estado" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="cep" class="form-label">CEP</label>
                        <input type="text" class="form-control" id="cep" name="cep" placeholder="00000-000" required>
                    </div>
                </div>

                <h5 class="mt-4">Contatos</h5>

                <div class="mb-3">
                    <label for="telefone_principal" class="form-label">Telefone Principal</label>
                    <input type="text" class="form-control" id="telefone_principal" name="telefone_principal" placeholder="(00) 0000-0000" required>
                </div>

                <div class="mb-3">
                    <label for="telefone_secundario" class="form-label">Telefone Secundário</label>
                    <input type="text" class="form-control" id="telefone_secundario" name="telefone_secundario" placeholder="(00) 0000-0000">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">E-mail Institucional</label>
                    <input type="email" class="form-control" id="email" name="email_institucional" placeholder="exemplo@organizacao.com" required>
                </div>

                <div class="mb-3">
                    <label for="senhaOrganizacao" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="senhaOrganizacao" name="senha" placeholder="Digite uma senha" required>
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" class="form-check-input" id="Check2" required>
                    <label class="form-check-label" for="Check2">Confirmo que as informações estão corretas</label>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-4">Cadastrar Organização</button>
                </div>

            </form>
        </div>
    </div>
</div>

<?php
include 'rodape.php';
?>
