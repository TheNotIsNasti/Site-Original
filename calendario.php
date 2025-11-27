<?php include 'cabecalho.php'; ?>

<link rel="stylesheet" href="calendario.css">

<div class="container">

    <div class="calendar-box">

        <!-- CALENDÁRIO -->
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

            <div class="days" id="calendar-days">
                <!-- Dias gerados pelo JS -->
            </div>
        </div>

        <!-- LATERAL DE INFORMAÇÕES -->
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
</div>

<script src="calendario.js"></script>
