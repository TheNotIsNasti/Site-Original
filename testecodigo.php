<style>
  body {
    font-family: sans-serif;
  }

  .container {
    display: flex; 
  }


.tab-buttons {
  display: flex;
  flex-direction: column; 
  width: 150px;
}

.tab-button {
  background-color:   border: none;
  outline: none;
  cursor: pointer;
  padding: 14px 16px;
  transition: 0.3s;
  text-align: left;
}

.tab-button:hover {
  background-color: }


.tab-button.active {
  background-color: }


.tab-content-container {
  flex-grow: 1; 
  padding: 20px;
  border: 1px solid   border-left: none; 
  min-height: 200px;
}


.tab-content {
  display: none; 
}

</style>
<div class="container">
  <!-- Abas de Navegação (Botões) -->
  <div class="tab-buttons">
    <button class="tab-button active" onclick="openTab(event, 'Tab1')">Aba 1</button>
    <button class="tab-button" onclick="openTab(event, 'Tab2')">Aba 2</button>
    <button class="tab-button" onclick="openTab(event, 'Tab3')">Aba 3</button>
    <button class="tab-button" onclick="openTab(event, 'Tab4')">Aba 4</button>
    <button class="tab-button" onclick="openTab(event, 'Tab5')">Aba 5</button>
    <button class="tab-button" onclick="openTab(event, 'Tab6')">Aba 6</button>
  </div>

  <!-- Painel Lateral com Conteúdo das Abas -->
  <div class="tab-content-container">
    <div id="Tab1" class="tab-content">
      <h3>Conteúdo da Aba 1</h3>
      <p>Este é o conteúdo para a Aba 1. Fica em um painel lateral.</p>
    </div>

    <div id="Tab2" class="tab-content" style="display:none;">
      <h3>Conteúdo da Aba 2</h3>
      <p>Este é o conteúdo para a Aba 2. Fica em um painel lateral.</p>
    </div>

    <div id="Tab3" class="tab-content" style="display:none;">
      <h3>Conteúdo da Aba 3</h3>
      <p>Este é o conteúdo para a Aba 3. Fica em um painel lateral.</p>
    </div>
    <div id="Tab4" class="tab-content" style="display:none;">
      <h3>Conteúdo da Aba 4</h3>
      <p>Este é o conteúdo para a Aba 4. Fica em um painel lateral.</p>
    </div>
    <div id="Tab5" class="tab-content" style="display:none;">
      <h3>Conteúdo da Aba 5</h3>
      <p>Este é o conteúdo para a Aba 5. Fica em um painel lateral.</p>
    </div>
    <div id="Tab6" class="tab-content" style="display:none;">
      <h3>Conteúdo da Aba 6</h3>
      <p>Este é o conteúdo para a Aba 6. Fica em um painel lateral.</p>
    </div>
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


