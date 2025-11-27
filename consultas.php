<style>
  body {
    font-family: Arial, sans-serif;
    margin: 0;
    background:     color:   }

  .container {
    display: flex;
    min-height: 100vh;
  }

  .tab-buttons {
    width: 220px;
    background:     display: flex;
    flex-direction: column;
    border-right: 2px solid   }

  .tab-button {
    padding: 16px;
    text-decoration: none;
    color:     font-weight: 600;
    font-size: 15px;
    border-bottom: 1px solid     transition: 0.3s;
    display: block;
  }

  .tab-button:hover {
    background:   }

  .tab-button.active {
    background:     color:     font-weight: 700;
  }

  .tab-content-container {
    flex-grow: 1;
    padding: 30px;
    background:   }

  h2 {
    font-size: 26px;
    color:   }

  p {
    font-size: 15px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
  }

  table th, table td {
    padding: 12px;
    border: 1px solid     text-align: left;
  }

  table th {
    background:     color:     font-weight: bold;
  }

  table tr:nth-child(even) {
    background:   }

  .btn {
    padding: 10px 16px;
    background:     border: none;
    color: white;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.2s;
  }

  .btn:hover {
    background:   }

  .card {
    background:     border: 1px solid     padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    box-shadow: 0px 2px 6px rgba(0,0,80,0.08);
  }
</style>


<div class="container">
  <div class="tab-buttons">
    <button class="tab-button active" onclick="openTab(event, 'Tab1')">Consultas Agendadas</button>
    <button class="tab-button" onclick="openTab(event, 'Tab2')">Histórico de Consultas</button>
    <button class="tab-button" onclick="openTab(event, 'Tab3')">Calendário</button>
  </div>

  <div class="tab-content-container">
    <div id="Tab1" class="tab-content">
      <h2>Consultas Agendadas</h2>
      <p>Abaixo estão suas próximas consultas marcadas:</p>

      <div class="card">
        <h3>Próxima consulta</h3>
        <p><strong>Médico:</strong> Dra. Ana Clara</p>
        <p><strong>Especialidade:</strong> Cardiologia</p>
        <p><strong>Data:</strong> 25/11/2025</p>
        <p><strong>Horário:</strong> 14:30</p>
        <button class="btn">Ver detalhes</button>
      </div>

      <h3>Outras consultas</h3>
      <table>
        <tr>
          <th>Médico</th>
          <th>Especialidade</th>
          <th>Data</th>
          <th>Hora</th>
          <th>Ações</th>
        </tr>

        <?php
        $consultas = [
          ["nome" => "Dr. Nilo Antonio", "esp" => "Dermatologia", "data" => "10/12/2025", "hora" => "09:15"],
          ["nome" => "Dra. Amanda Souza", "esp" => "Neurologia", "data" => "12/12/2025", "hora" => "13:00"],
          ["nome" => "Dr. Pedro Henrique", "esp" => "Oftalmologia", "data" => "20/12/2025", "hora" => "16:40"],
        ];

        foreach ($consultas as $c) {
          echo "
          <tr>
          <td>{$c['nome']}</td>
          <td>{$c['esp']}</td>
          <td>{$c['data']}</td>
          <td>{$c['hora']}</td>
          <td><button class='btn'>Detalhes</button></td>
          </tr>
          ";
        }
        ?>
      </table>

    </div>

    <div id="Tab2" class="tab-content" style="display:none;">
     <h2>Histórico de Consultas</h2>
     <p>Estas são todas as consultas já realizadas por você:</p>

     <?php
     $historico = [
      ["medico" => "Dr. João Batista", "esp" => "Clinico Geral", "data" => "05/08/2025", "status" => "Finalizada"],
      ["medico" => "Dra. Elisa Moura", "esp" => "Pediatria", "data" => "12/09/2025", "status" => "Finalizada"],
      ["medico" => "Dr. Vitor Ramos", "esp" => "Ortopedia", "data" => "30/09/2025", "status" => "Finalizada"],
    ];
    ?>

    <?php foreach ($historico as $h): ?>
      <div class="card">
        <h3><?= $h["data"] ?> — <?= $h["esp"] ?></h3>
        <p><strong>Médico:</strong> <?= $h["medico"] ?></p>
        <p><strong>Status:</strong> <?= $h["status"] ?></p>

        <button class="btn">Ver relatório</button>
      </div>
    <?php endforeach; ?>

    <h3>Histórico completo</h3>

    <table>
      <tr>
        <th>Data</th>
        <th>Médico</th>
        <th>Especialidade</th>
        <th>Status</th>
      </tr>

      <?php foreach ($historico as $h): ?>
        <tr>
          <td><?= $h["data"] ?></td>
          <td><?= $h["medico"] ?></td>
          <td><?= $h["esp"] ?></td>
          <td><?= $h["status"] ?></td>
        </tr>
      <?php endforeach; ?>
    </table>

  </div>

  <div id="Tab3" class="tab-content" style="display:none;">

    <link rel="stylesheet" href="calendario.css">

    <div class="calendar-box">

      <div class="calendar">
        <div class="calendar-header">
          <button id="prev-month">◀</button>
          <h2 id="month-year">Carregando…</h2>
          <button id="next-month">▶</button>
        </div>

        <div class="week-days">
          <span>SEG</span><span>TER</span><span>QUA</span>
          <span>QUI</span><span>SEX</span><span>SÁB</span><span>DOM</span>
        </div>

        <div class="days" id="calendar-days"></div>
      </div>
      <div class="side-panel" id="side-panel">
        <div class="side-header">
          <h3 id="side-date">Data</h3>
          <button id="close-panel">✖</button>
        </div>

        <div class="side-content">
          <p><strong>Dia da semana:</strong> <span id="side-weekday"></span></p>
          <p><strong>Notas:</strong></p>
          <textarea id="side-notes" placeholder="Escreva algo sobre esse dia..."></textarea>
        </div>

        <button id="save-notes" class="save-btn">Salvar</button>
      </div>

    </div>

    <script src="calendario.js"></script>

  </div>

</div>

<script>
  function openTab(evt, tabName) {
    var i, tabcontent, tablinks;

    tabcontent = document.getElementsByClassName("tab-content");
    for (i = 0; i < tabcontent.length; i++) {
      tabcontent[i].style.display = "none";
    }

    tablinks = document.getElementsByClassName("tab-button");
    for (i = 0; i < tablinks.length; i++) {
      tablinks[i].className = tablinks[i].className.replace(" active", "");
    }

    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.className += " active";
  }

  document.addEventListener("DOMContentLoaded", (event) => {
    document.querySelector(".tab-button").click();
  });
</script>

<script src="script.js"></script>


