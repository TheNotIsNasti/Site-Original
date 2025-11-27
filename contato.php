<?php 
$pagina_atual = 'contato'; 
include 'cabecalho.php'; 
?>

<link rel="stylesheet" href="contato.css">

<div class="top-bar">
    <a href="index.php" class="voltar">⟵ Voltar</a>
</div>

<h1 class="text-center my-4">UNIDADES DE SAÚDE - CONTATO</h1>

<?php
$psfs = [
    ["nome" => "PSF Platina", "foto" => "psf_platina.jpeg", "endereco" => "Rua Joaquim Alves Paranaíba, n.187", "telefone" => "(34) 3268-4685"],
    ["nome" => "PSF Maria Vilela", "foto" => "psf_mariavilela.png", "endereco" => "Rua Presidente Roosevelt, n.1255", "telefone" => "(34) 3268-4514"],
    ["nome" => "PSF Alvorada", "foto" => "psf_alvorada.png", "endereco" => "Rua dos Mognos, n.494", "telefone" => "(34) 3269-6289"],
    ["nome" => "PSF Novo Tempo", "foto" => "psf_novotempo.png", "endereco" => "Avenida Minas Gerais, n.4977", "telefone" => "(34) 3269-6599"],
    ["nome" => "PSF Sol Nascente", "foto" => "psf_solnascente.png", "endereco" => "Rua Diva Paranaíba de Andrade, n.344", "telefone" => "(34) 3268-9090"],
    ["nome" => "PSF Novo Horizonte", "foto" => "psf_novohorizonte.webp", "endereco" => "Avenida 23, n.193", "telefone" => "(34) 3268-9400"],
    ["nome" => "PSF Santa Maria", "foto" => "psf_santamaria.png", "endereco" => "Rua 24, n.3944", "telefone" => "(34) 3262-1932"],
    ["nome" => "PSF Pirapitinga", "foto" => "psf_pirapitinga.png", "endereco" => "Rua Uberlândia, n.548", "telefone" => "(34) 3268-9765"],
    ["nome" => "PSF Camargo", "foto" => "psf_camargo.png", "endereco" => "Rua Maria Conceição Goulart Furtado, n.726", "telefone" => "(34) 3269-4573"],
    ["nome" => "PSF Natal", "foto" => "psf_natal.png", "endereco" => "Avenida 39 com Rua 6, n.1006", "telefone" => " (34)3268-1102"],
    ["nome" => "PSF Setor Norte", "foto" => "psf_setornorte.png", "endereco" => "Rua 12A, n.234", "telefone" => "(34)3269-1131"],
    ["nome" => "PSF Nova Ituiutaba 1", "foto" => "psf_novaituiutaba.png", "endereco" => "Rua Lázaro José dos Santos, n. 940", "telefone" => "(34)3261-3723"]
];
?>

<div class="container mb-5">
    <div class="row justify-content-center">
        <?php foreach ($psfs as $psf): ?>
            <div class="col-12 col-md-4 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="<?= $psf['foto'] ?>" class="card-img-top" alt="<?= $psf['nome'] ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= $psf['nome'] ?></h5>
                        <p class="card-text">
                            <?= $psf['endereco'] ?><br>
                            <strong>Telefone:</strong> <?= $psf['telefone'] ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'rodape.php'; ?>
