<style>
  body {
    font-family: sans-serif;
    background:     margin: 0;
    padding: 0;
  }

  .container {
    display: flex;
  }

  .tab-buttons {
    display: flex;
    flex-direction: column;
    width: 200px;
    background:     border-right: 2px solid   }

  .tab-button {
    background-color:     border: none;
    outline: none;
    cursor: pointer;
    padding: 16px;
    transition: 0.2s;
    text-align: left;
    font-size: 15px;
  }

  .tab-button:hover {
    background-color:   }

  .tab-button.active {
    background-color:     font-weight: bold;
  }

  .tab-content-container {
    flex-grow: 1;
    padding: 25px;
    background:     min-height: 100vh;
  }

  .tab-content {
    display: none;
  }

  .card {
    background:     border: 1px solid     padding: 15px;
    margin-bottom: 20px;
    border-radius: 8px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
  }

  table th, table td {
    padding: 10px;
    border-bottom: 1px solid   }

  table th {
    background:   }

  .btn {
    padding: 8px 14px;
    background:     color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
  }

  .btn:hover {
    background:   }

  .input {
    width: 100%;
    padding: 10px;
    border: 1px solid     border-radius: 6px;
    margin-bottom: 10px;
  }
</style>

<div class="container">
  <div class="tab-buttons">
    <button class="tab-button active" onclick="openTab(event, 'Tab1')">Painel Geral</button>
    <button class="tab-button" onclick="openTab(event, 'Tab2')">Agendar Consultas</button>
    <button class="tab-button" onclick="openTab(event, 'Tab3')">Lista de Consultas</button>
    <button class="tab-button" onclick="openTab(event, 'Tab4')">Marcar Calendário</button>
    <button class="tab-button" onclick="openTab(event, 'Tab5')">Gestão e Relatórios</button>
  </div>

  <div class="tab-content-container">

    <div id="Tab1" class="tab-content">
      <h2>Painel Geral</h2>
      <div class="card">
        <?php
        $consultasHoje = 5;
        $consultasMes = 42;
        $pacientesAtivos = 128;
        ?>
        <p><strong>Consultas hoje:</strong> <?= $consultasHoje ?></p>
        <p><strong>Total no mês:</strong> <?= $consultasMes ?></p>
        <p><strong>Pacientes ativos:</strong> <?= $pacientesAtivos ?></p>
      </div>
    </div>

    <div id="Tab2" class="tab-content" style="display:none;">
      <h2>Agendar Consultas</h2>
      <form method="POST">
        <input class="input" type="text" name="nome" placeholder="Nome do paciente">
        <input class="input" type="text" name="medico" placeholder="Médico responsável">
        <input class="input" type="text" name="especialidade" placeholder="Especialidade">
        <input class="input" type="date" name="data">
        <input class="input" type="time" name="hora">
        <button class="btn">Agendar</button>
      </form>
    </div>

    <div id="Tab3" class="tab-content" style="display:none;">
      <h2>Lista de Consultas</h2>
      <?php
      $lista = [
        ["paciente" => "Carlos Silva", "medico" => "Dra. Amanda", "data" => "22/11/2025", "hora" => "10:00"],
        ["paciente" => "Julia Reis", "medico" => "Dr. Nilo", "data" => "25/11/2025", "hora" => "14:30"],
        ["paciente" => "Ana Paula", "medico" => "Dr. Pedro", "data" => "30/11/2025", "hora" => "09:15"]
      ];
      ?>

      <table>
        <tr>
          <th>Paciente</th>
          <th>Médico</th>
          <th>Data</th>
          <th>Hora</th>
          <th>Ações</th>
        </tr>

        <?php foreach ($lista as $l): ?>
        <tr>
          <td><?= $l["paciente"] ?></td>
          <td><?= $l["medico"] ?></td>
          <td><?= $l["data"] ?></td>
          <td><?= $l["hora"] ?></td>
          <td><button class="btn">Detalhes</button></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>

    <div id="Tab4" class="tab-content" style="display:none;">
      <h2>Marcar Calendário</h2>
      <p>Selecione uma data para registrar um evento.</p>
      <input class="input" type="date">
      <input class="input" type="text" placeholder="Descrição do evento">
      <button class="btn">Registrar</button>
    </div>

    <div id="Tab5" class="tab-content" style="display:none;">
      <h2>Gestão e Relatórios</h2>
      <div class="card">
        <p>Relatório semanal disponível</p>
        <button class="btn">Baixar PDF</button>
      </div>

      <div class="card">
        <p>Gerenciar pacientes, médicos e sistema.</p>
        <button class="btn">Abrir painel</button>
      </div>
    </div>
  </div>
</div>

<script>
  function openTab(evt, tabName) {
    var i, tabcontent, tablinks;
    tabcontent = document.getElementsByClassName("tab-content");
    for (i = 0; i < tabcontent.length; i++) tabcontent[i].style.display = "none";
    tablinks = document.getElementsByClassName("tab-button");
    for (i = 0; i < tablinks.length; i++) tablinks[i].className = tablinks[i].className.replace(" active", "");
    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.className += " active";
  }

  document.addEventListener("DOMContentLoaded", () => {
    document.querySelector(".tab-button").click();
  });
</script>
