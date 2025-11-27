// =========================
//      VARIÁVEIS
// =========================

let date = new Date();
const monthYear = document.getElementById("month-year");
const daysContainer = document.getElementById("calendar-days");

const sidePanel = document.getElementById("side-panel");
const sideDate = document.getElementById("side-date");
const sideWeekday = document.getElementById("side-weekday");
const sideNotes = document.getElementById("side-notes");

const closePanel = document.getElementById("close-panel");
const saveNotes = document.getElementById("save-notes");


// =========================
//     NOMES PT-BR
// =========================

const meses = [
    "Janeiro","Fevereiro","Março","Abril","Maio","Junho",
    "Julho","Agosto","Setembro","Outubro","Novembro","Dezembro"
];

const diasSemana = [
    "Domingo","Segunda","Terça","Quarta","Quinta","Sexta","Sábado"
];


// =========================
//   GERAR CALENDÁRIO
// =========================

function carregarCalendario() {
    const ano = date.getFullYear();
    const mes = date.getMonth();

    monthYear.textContent = `${meses[mes]} de ${ano}`;

    const primeiroDiaSemana = new Date(ano, mes, 1).getDay();
    const ultimoDia = new Date(ano, mes + 1, 0).getDate();

    daysContainer.innerHTML = "";

    let offset = primeiroDiaSemana === 0 ? 6 : primeiroDiaSemana - 1;

    for (let i = 0; i < offset; i++) {
        daysContainer.innerHTML += `<div class="empty"></div>`;
    }

    for (let d = 1; d <= ultimoDia; d++) {
        const hoje = new Date();

        const classeHoje =
            d === hoje.getDate() &&
            mes === hoje.getMonth() &&
            ano === hoje.getFullYear()
            ? "today"
            : "";

        const div = document.createElement("div");
        div.className = classeHoje;
        div.textContent = d;

        div.addEventListener("click", () => abrirLateral(d, mes, ano));

        daysContainer.appendChild(div);
    }
}

carregarCalendario();


// =========================
//   BOTÕES DE TROCA
// =========================

document.getElementById("next-month").onclick = () => {
    date.setMonth(date.getMonth() + 1);
    carregarCalendario();
};

document.getElementById("prev-month").onclick = () => {
    date.setMonth(date.getMonth() - 1);
    carregarCalendario();
};


// =========================
//   PAINEL LATERAL
// =========================

function abrirLateral(dia, mes, ano) {
    const data = new Date(ano, mes, dia);
    sideDate.textContent = `${dia} de ${meses[mes]} de ${ano}`;
    sideWeekday.textContent = diasSemana[data.getDay()];

    const chave = `nota-${ano}-${mes}-${dia}`;
    sideNotes.value = localStorage.getItem(chave) || "";

    sidePanel.classList.add("open");
}

closePanel.onclick = () => {
    sidePanel.classList.remove("open");
};

saveNotes.onclick = () => {
    const chave = sideDate.textContent.replace(/ /g, "_");
    localStorage.setItem(chave, sideNotes.value);
    alert("Salvo!");
};
