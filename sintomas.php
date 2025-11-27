<link rel="stylesheet" href="sintomas.css">

<div class="container">

  <!-- Botões das Abas -->
  <div class="tab-buttons">
    <button class="tab-button" onclick="openTab(event, 'Tab1')">Dores</button>
    <button class="tab-button" onclick="openTab(event, 'Tab2')">Febre</button>
    <button class="tab-button" onclick="openTab(event, 'Tab3')">Fadiga e Fraqueza</button>
    <button class="tab-button" onclick="openTab(event, 'Tab4')">Alterações de Peso</button>
    <button class="tab-button" onclick="openTab(event, 'Tab5')">Gastrintestinais</button>
    <button class="tab-button" onclick="openTab(event, 'Tab6')">Respiratórios</button>
    <button class="tab-button" onclick="openTab(event, 'Tab7')">Neurológicos</button>
    <button class="tab-button" onclick="openTab(event, 'Tab8')">Cutâneos</button>
    <button class="tab-button" onclick="openTab(event, 'Tab9')">Urinários</button>
    <button class="tab-button" onclick="openTab(event, 'Tab10')">Hemorragia</button>
  </div>

  
  <div class="tab-content-container">

    <!-- TAB 1 -->
    <div id="Tab1" class="tab-content" style="display:none;">
      <h3>Selecione os tipos de dor que você está sentindo no momento.</h3>

      <?php  
      $sintomas = [
        ["nome" => "Dor de Cabeça",        "foto" => "dor_na_cabeça.png",        "button" => "Selecionar"],
        ["nome" => "Dor Muscular",         "foto" => "dor_muscular.png",         "button" => "Selecionar"],
        ["nome" => "Dor nas Articulações", "foto" => "dor_na_articulação.png",   "button" => "Selecionar"],
        ["nome" => "Dor Abdominal",        "foto" => "dor_abdominal.png",        "button" => "Selecionar"],
        ["nome" => "Dor nas Costas",       "foto" => "dor_nas_costas.png",       "button" => "Selecionar"],
        ["nome" => "Dor no Peito",         "foto" => "dor_no_peito.png",         "button" => "Selecionar"],
        ["nome" => "Dor de Garganta",      "foto" => "dor_de_garganta.png",      "button" => "Selecionar"],
        ["nome" => "Dor no Ombro",         "foto" => "dor_no_ombro.png",         "button" => "Selecionar"],
      ];
      ?>
      
      <div class="container mb-5">
        <div class="cards-row">
          <?php foreach($sintomas as $sintoma): ?>
            <div class="col-12 col-md-4 col-lg-3 mb-4">
              <div class="card h-100 shadow-sm">
                <img src="<?= $sintoma['foto'] ?>" class="card-img-top" alt="<?= $sintoma['nome'] ?>">
                <div class="card-body text-center">
                  <h5 class="card-title"><?= $sintoma['nome'] ?></h5>
                  <button class="btn btn-primary"><?= $sintoma['button'] ?></button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>


    <!-- TAB 2 -->
    <div id="Tab2" class="tab-content" style="display:none;">
      <h3>Marque os sintomas relacionados à febre e alterações de temperatura.</h3>

      <?php  
      $febre = [
        ["nome" => "Febre acima de 38°C",        "foto" => "febre_acima_38.png",        "button" => "Selecionar"],
        ["nome" => "Febre baixa prolongada",     "foto" => "febre_baixa_prolongada.png","button" => "Selecionar"],
        ["nome" => "Calafrios",                  "foto" => "calafrios.png",             "button" => "Selecionar"],
        ["nome" => "Suor excessivo",             "foto" => "suor_excessivo.png",        "button" => "Selecionar"],
        ["nome" => "Sensação de corpo quente",   "foto" => "sensacao_corpo_quente.png", "button" => "Selecionar"],
        ["nome" => "Tremores",                   "foto" => "tremores.png",              "button" => "Selecionar"],
      ];
      ?>

      <div class="container mb-5">
        <div class="cards-row">
          <?php foreach($febre as $item): ?>
            <div class="col-12 col-md-4 col-lg-3 mb-4">
              <div class="card h-100 shadow-sm">
                <img src="<?= $item['foto'] ?>" class="card-img-top" alt="<?= $item['nome'] ?>">
                <div class="card-body text-center">
                  <h5 class="card-title"><?= $item['nome'] ?></h5>
                  <button class="btn btn-primary"><?= $item['button'] ?></button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>


    <!-- TAB 3 -->
    <div id="Tab3" class="tab-content" style="display:none;">
      <h3>Escolha os sintomas que indicam cansaço, fraqueza ou perda de energia.</h3>

      <?php  
      $fadiga = [
        ["nome" => "Cansaço excessivo",         "foto" => "cansaco_excessivo.png",       "button" => "Selecionar"],
        ["nome" => "Fraqueza muscular",         "foto" => "fraqueza_muscular.png",       "button" => "Selecionar"],
        ["nome" => "Sonolência em excesso",     "foto" => "sonolencia_excesso.png",      "button" => "Selecionar"],
        ["nome" => "Sensação de desmaio",       "foto" => "sensacao_desmaio.png",        "button" => "Selecionar"],
        ["nome" => "Falta de energia",          "foto" => "falta_energia.png",           "button" => "Selecionar"],
        ["nome" => "Fadiga após esforço leve",  "foto" => "fadiga_esforco_leve.png",     "button" => "Selecionar"],
      ];
      ?>

      <div class="container mb-5">
       <div class="cards-row">
        <?php foreach($fadiga as $item): ?>
          <div class="col-12 col-md-4 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm">
              <img src="<?= $item['foto'] ?>" class="card-img-top" alt="<?= $item['nome'] ?>">
              <div class="card-body text-center">
                <h5 class="card-title"><?= $item['nome'] ?></h5>
                <button class="btn btn-primary"><?= $item['button'] ?></button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- TAB 4 -->
  <div id="Tab4" class="tab-content" style="display:none;">
    <h3>Informe se você percebeu mudanças recentes no peso ou apetite.</h3>

    <?php  
    $alteracoes_peso = [
      ["nome" => "Perda de peso repentina",   "foto" => "perda_peso_repentino.png",  "button" => "Selecionar"],
      ["nome" => "Ganho de peso repentino",   "foto" => "ganho_peso_repentino.png",  "button" => "Selecionar"],
      ["nome" => "Perda de apetite",          "foto" => "perda_apetite.png",         "button" => "Selecionar"],
      ["nome" => "Aumento do apetite",        "foto" => "aumento_apetite.png",       "button" => "Selecionar"],
      ["nome" => "Inchaço corporal",          "foto" => "inchaco_corporal.png",      "button" => "Selecionar"],
    ];
    ?>

    <div class="container mb-5">
      <div class="cards-row">
        <?php foreach($alteracoes_peso as $item): ?>
          <div class="col-12 col-md-4 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm">
              <img src="<?= $item['foto'] ?>" class="card-img-top" alt="<?= $item['nome'] ?>">
              <div class="card-body text-center">
                <h5 class="card-title"><?= $item['nome'] ?></h5>
                <button class="btn btn-primary"><?= $item['button'] ?></button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- TAB 5 -->
  <div id="Tab5" class="tab-content" style="display:none;">
    <h3>Informe se você está apresentando sintomas gastrointestinais.</h3>

    <?php  
    $gastro = [
      ["nome" => "Náuseas",              "foto" => "nauseas.png",               "button" => "Selecionar"],
      ["nome" => "Vômitos",              "foto" => "vomitos.png",               "button" => "Selecionar"],
      ["nome" => "Diarreia",             "foto" => "diarreia.png",              "button" => "Selecionar"],
      ["nome" => "Prisão de ventre",     "foto" => "prisao_ventre.png",         "button" => "Selecionar"],
      ["nome" => "Azia",                 "foto" => "azia.png",                  "button" => "Selecionar"],
      ["nome" => "Gases",                "foto" => "gases.png",                 "button" => "Selecionar"],
      ["nome" => "Inchaço abdominal",    "foto" => "inchaco_abdominal.png",     "button" => "Selecionar"],
    ];
    ?>


    <div class="container mb-5">
      <div class="cards-row">
        <?php foreach($gastro as $item): ?>
          <div class="col-12 col-md-4 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm">
              <img src="<?= $item['foto'] ?>" class="card-img-top" alt="<?= $item['nome'] ?>">
              <div class="card-body text-center">
                <h5 class="card-title"><?= $item['nome'] ?></h5>
                <button class="btn btn-primary"><?= $item['button'] ?></button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- TAB 6 -->
  <div id="Tab6" class="tab-content" style="display:none;">
    <h3>Marque sintomas relacionados à respiração e vias aéreas.</h3>

    <?php  
    $respiratorios = [
      ["nome" => "Tosse",                   "foto" => "tosse.png",                   "button" => "Selecionar"],
      ["nome" => "Falta de ar",             "foto" => "falta_de_ar.png",             "button" => "Selecionar"],
      ["nome" => "Chiado no peito",         "foto" => "chiado_no_peito.png",         "button" => "Selecionar"],
      ["nome" => "Congestão nasal",         "foto" => "congestao_nasal.png",         "button" => "Selecionar"],
      ["nome" => "Coriza",                  "foto" => "coriza.png",                  "button" => "Selecionar"],
      ["nome" => "Dor no peito ao respirar","foto" => "dor_no_peito_respirar.png",   "button" => "Selecionar"],
      ["nome" => "Tosse com catarro",       "foto" => "tosse_com_catarro.png",       "button" => "Selecionar"],
    ];
    ?>

    <div class="container mb-5">
      <div class="cards-row">
        <?php foreach($respiratorios as $item): ?>
          <div class="col-12 col-md-4 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm">
              <img src="<?= $item['foto'] ?>" class="card-img-top" alt="<?= $item['nome'] ?>">
              <div class="card-body text-center">
                <h5 class="card-title"><?= $item['nome'] ?></h5>
                <button class="btn btn-primary"><?= $item['button'] ?></button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- TAB 7 -->
  <div id="Tab7" class="tab-content" style="display:none;">
    <h3>Escolha os sintomas que envolvem o sistema nervoso ou alterações neurológicas.</h3>

    <?php  
    $neurologicos = [
      ["nome" => "Tontura",              "foto" => "tontura.png",              "button" => "Selecionar"],
      ["nome" => "Desmaio",              "foto" => "desmaio.png",              "button" => "Selecionar"],
      ["nome" => "Formigamento",         "foto" => "formigamento.png",         "button" => "Selecionar"],
      ["nome" => "Perda de equilíbrio",  "foto" => "perda_equilibrio.png",     "button" => "Selecionar"],
      ["nome" => "Confusão mental",      "foto" => "confusao_mental.png",      "button" => "Selecionar"],
      ["nome" => "Convulsões",           "foto" => "convulsoes.png",           "button" => "Selecionar"],
      ["nome" => "Problemas de memória", "foto" => "problemas_memoria.png",    "button" => "Selecionar"],
      ["nome" => "Visão turva",          "foto" => "visao_turva.png",          "button" => "Selecionar"],
    ];
    ?>

    <div class="container mb-5">
      <div class="cards-row">
        <?php foreach($neurologicos as $item): ?>
          <div class="col-12 col-md-4 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm">
              <img src="<?= $item['foto'] ?>" class="card-img-top" alt="<?= $item['nome'] ?>">
              <div class="card-body text-center">
                <h5 class="card-title"><?= $item['nome'] ?></h5>
                <button class="btn btn-primary"><?= $item['button'] ?></button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- TAB 8 -->
  <div id="Tab8" class="tab-content" style="display:none;">
    <h3>Indique quaisquer mudanças, irritações ou lesões na pele.</h3>

    <?php  
    $cutaneos = [
      ["nome" => "Manchas na pele",     "foto" => "manchas_pele.png",         "button" => "Selecionar"],
      ["nome" => "Coceira",             "foto" => "coceira.png",              "button" => "Selecionar"],
      ["nome" => "Vermelhidão",         "foto" => "vermelhidao.png",          "button" => "Selecionar"],
      ["nome" => "Inchaço",             "foto" => "inchaco.png",              "button" => "Selecionar"],
      ["nome" => "Bolhas",              "foto" => "bolhas.png",               "button" => "Selecionar"],
      ["nome" => "Feridas abertas",     "foto" => "feridas_abertas.png",      "button" => "Selecionar"],
      ["nome" => "Descamação",          "foto" => "descamacao.png",           "button" => "Selecionar"],
      ["nome" => "Erupções (rash)",     "foto" => "rash.png",                 "button" => "Selecionar"],
    ];
    ?>

    <div class="container mb-5">
     <div class="cards-row">
      <?php foreach($cutaneos as $item): ?>
        <div class="col-12 col-md-4 col-lg-3 mb-4">
          <div class="card h-100 shadow-sm">
            <img src="<?= $item['foto'] ?>" class="card-img-top" alt="<?= $item['nome'] ?>">
            <div class="card-body text-center">
              <h5 class="card-title"><?= $item['nome'] ?></h5>
              <button class="btn btn-primary"><?= $item['button'] ?></button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- TAB 9 -->
<div id="Tab9" class="tab-content" style="display:none;">
  <h3>Selecione sintomas relacionados ao trato urinário.</h3>

  <?php  
  $urinarios = [
    ["nome" => "Dor ao urinar",               "foto" => "dor_ao_urinar.png",          "button" => "Selecionar"],
    ["nome" => "Urina escura",                "foto" => "urina_escura.png",           "button" => "Selecionar"],
    ["nome" => "Urinar com muita frequência", "foto" => "urinar_frequencia.png",      "button" => "Selecionar"],
    ["nome" => "Dificuldade para urinar",     "foto" => "dificuldade_urinar.png",     "button" => "Selecionar"],
    ["nome" => "Sangue na urina",             "foto" => "sangue_urina.png",           "button" => "Selecionar"],
    ["nome" => "Odor forte na urina",         "foto" => "odor_forte.png",             "button" => "Selecionar"],
    ["nome" => "Incontinência urinária",      "foto" => "incontinencia_urinaria.png", "button" => "Selecionar"],
  ];
  ?>

  <div class="container mb-5">
    <div class="cards-row">
      <?php foreach($urinarios as $item): ?>
        <div class="col-12 col-md-4 col-lg-3 mb-4">
          <div class="card h-100 shadow-sm">
            <img src="<?= $item['foto'] ?>" class="card-img-top" alt="<?= $item['nome'] ?>">
            <div class="card-body text-center">
              <h5 class="card-title"><?= $item['nome'] ?></h5>
              <button class="btn btn-primary"><?= $item['button'] ?></button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- TAB 10 -->
<div id="Tab10" class="tab-content" style="display:none;">
  <h3>Marque qualquer tipo de sangramento anormal que esteja ocorrendo.</h3>

  <?php  
  $hemorragia = [
    ["nome" => "Sangramento nasal frequente",         "foto" => "sangramento_nasal.png",   "button" => "Selecionar"],
    ["nome" => "Sangramento gengival",                "foto" => "sangramento_gengival.png",     "button" => "Selecionar"],
    ["nome" => "Hematomas fáceis",                    "foto" => "hematomas_faceis.png",         "button" => "Selecionar"],
    ["nome" => "Sangramento prolongado após cortes",  "foto" => "sangramento_cortes.png",       "button" => "Selecionar"],
    ["nome" => "Menstruação muito intensa",           "foto" => "menstruacao_intensa.png",      "button" => "Selecionar"],
    ["nome" => "Sangue nas fezes",                    "foto" => "sangue_fezes.png",             "button" => "Selecionar"],
    ["nome" => "Sangue na urina",                     "foto" => "sangue_urina.png",             "button" => "Selecionar"],
    ["nome" => "Tosse com sangue",                    "foto" => "tosse_sangue.png",             "button" => "Selecionar"],
  ];
  ?>

  <div class="container mb-5">
    <div class="cards-row">
      <?php foreach($hemorragia as $item): ?>
        <div class="col-12 col-md-4 col-lg-3 mb-4">
          <div class="card h-100 shadow-sm">
            <img src="<?= $item['foto'] ?>" class="card-img-top" alt="<?= $item['nome'] ?>">
            <div class="card-body text-center">
              <h5 class="card-title"><?= $item['nome'] ?></h5>
              <button class="btn btn-primary"><?= $item['button'] ?></button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

</div>
</div>

<script>
  function openTab(evt, tabName) {
    var tabcontent = document.getElementsByClassName("tab-content");
    var tablinks = document.getElementsByClassName("tab-button");

    for (let i = 0; i < tabcontent.length; i++) {
      tabcontent[i].style.display = "none";
    }

    for (let i = 0; i < tablinks.length; i++) {
      tablinks[i].classList.remove("active");
    }

    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.classList.add("active");
  }

  document.addEventListener("DOMContentLoaded", () => {
    document.querySelector(".tab-button").click();
  });
</script>


<script src="script.js"></script>


