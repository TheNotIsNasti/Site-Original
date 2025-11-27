<?php
?>

<style>
    body {
        font-family: Arial, sans-serif;
        line-height: 1.6;
        margin: 0;
        padding: 0;
        background-color:     }
    header {
        background-color:         color:         padding: 20px 0;
        text-align: center;
    }
    header h1 {
        margin: 0;
    }
    .container {
        width: 90%;
        max-width: 900px;
        margin: 20px auto;
        background-color:         padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
        color:         margin-top: 30px;
    }
    ul {
        list-style-type: disc;
        padding-left: 20px;
    }
    .cta-button {
        display: inline-block;
        margin: 10px 10px 0 0;
        padding: 10px 20px;
        background-color:         color:         text-decoration: none;
        border-radius: 5px;
        transition: 0.3s;
    }
    .cta-button:hover {
        background-color:     }
    p {
        margin-bottom: 15px;
    }
</style>


<header>
    <h1>Saúde Digital</h1>
    <p>Facilitando o acesso à saúde para todos</p>
</header>

<div class="container">
    <h2>Sobre o Site</h2>
    <p>O avanço da tecnologia tem se mostrado um importante aliado na aproximação entre o cidadão e os serviços básicos de saúde. Nesse contexto, este site foi desenvolvido como uma ferramenta de apoio e orientação, com o objetivo de facilitar o acesso da população às informações sobre as unidades PSF (Programa de Saúde da Família) e UBS (Unidades Básicas de Saúde).</p>
    <p>A proposta é oferecer uma plataforma digital moderna e acessível, que disponibilize dados atualizados sobre o funcionamento das PSF e UBS, localização geográfica, orientações sobre sintomas e notificações personalizadas. Dessa forma, busca-se ampliar o acesso à informação, otimizar o direcionamento dos pacientes e apoiar a gestão pública na organização dos serviços de saúde.</p>

    <h2>Missão</h2>
    <p>Nosso objetivo é oferecer uma experiência digital que conecte o cidadão aos serviços de saúde de forma rápida, confiável e personalizada, promovendo cuidado, agilidade e informação em tempo real.</p>

    <h2>Funcionalidades Principais</h2>
    <ul>
        <li><strong>Cadastro de Usuários:</strong> Permite que os cidadãos criem uma conta, recebam alertas personalizados por e-mail, acessem recomendações de saúde e consultem informações sobre suas consultas e histórico de atendimento.</li>
        <li><strong>Cadastro de Organizações:</strong> UBS e PSF podem registrar seus dados, horários de funcionamento, serviços disponíveis e atualizações de atendimento, garantindo informações sempre precisas e atualizadas para a população.</li>
        <li><strong>Redirecionamento Rápido por Sintomas:</strong> O usuário pode informar seus sintomas e será direcionado rapidamente para a unidade de saúde mais adequada, evitando deslocamentos desnecessários e agilizando o atendimento.</li>
        <li><strong>Agendamento de Consultas:</strong> Permite visualizar horários disponíveis nas unidades de saúde e marcar consultas diretamente pelo site, simplificando o processo e economizando tempo.</li>
        <li><strong>Atendimento Online:</strong> Algumas UBS e PSF oferecem teleatendimento e suporte digital, permitindo consultas remotas e orientação médica de forma segura.</li>
        <li><strong>Localização e Rotas:</strong> Identifique facilmente a unidade de saúde mais próxima com integração GPS e rotas detalhadas.</li>
        <li><strong>Informações Atualizadas e Alertas Personalizados:</strong> O site fornece dados sobre funcionamento das unidades, notificações de saúde e orientações de prevenção de doenças, mantendo a população informada.</li>
    </ul>

    <h2>Benefícios de Usar o Site</h2>
    <p>Nosso site contribui para uma comunicação mais eficiente entre os serviços públicos de saúde e a comunidade, promovendo cuidado, agilidade e informação de forma acessível a todos.</p>
    <p>Com funcionalidades como cadastro de usuários e organizações, redirecionamento rápido por sintomas, agendamento de consultas e atendimento online, oferecemos uma experiência digital completa que aproxima o cidadão dos serviços de saúde de maneira prática e confiável.</p>

    <a href="cadastrar.php" class="cta-button">Cadastre-se Agora</a>
    <a href="contato.php" class="cta-button">Veja Unidades de Saúde</a>
</div>

<?php
include 'rodape.php';
?>