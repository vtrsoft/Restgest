<?php

// public/index.php - O ponto de entrada principal da aplicação.

// Define o título para a página inicial.
$title = 'Página Inicial - Snack-Bar Gest';

// Inicia o buffer de saída para capturar o conteúdo da view.
ob_start();

// Inclui o conteúdo específico da página inicial.
include __DIR__ . '/../views/home.php';

// Armazena o conteúdo capturado na variável $content.
$content = ob_get_clean();

// Inclui o layout principal, que irá renderizar a página completa
// utilizando as variáveis $title e $content.
include __DIR__ . '/../views/layout.php';
