<?php
// Inicia a sessão
session_start();

// Remove todas as variáveis de sessão
session_unset();

// Destrói a sessão completamente
session_destroy();

// Reinicia a sessão para evitar avisos em outras páginas
session_start();

// Redireciona para a página inicial
header("Location: index.php");
exit();
