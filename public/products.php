<?php

// public/products.php

// Este ficheiro é o ponto de entrada para a página de listagem de produtos.

// Inclui o autoloader do Composer. Este ficheiro será gerado quando executar `composer install`.
// Por agora, vamos precisar de o criar manualmente ou de incluir as classes diretamente se não usarmos o Composer já.
// Assumindo que o Composer será usado:
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
} else {
    // Fallback para inclusão manual se o autoloader não existir.
    // Isto é útil durante o desenvolvimento inicial antes de correr o composer.
    require_once __DIR__ . '/../src/Database.php';
    require_once __DIR__ . '/../src/Model/Entity/Product.php';
    require_once __DIR__ . '/../src/Model/Repository/ProductRepository.php';
}


use App\Model\Repository\ProductRepository;

try {
    // 1. Lógica do Controlador
    // Cria uma instância do repositório de produtos.
    $productRepository = new ProductRepository();

    // Obtém todos os produtos da base de dados.
    $products = $productRepository->findAll();

    // Define o título da página.
    $title = 'Lista de Produtos';

    // 2. Renderização da View
    // Inicia o buffer de saída para capturar o HTML da view.
    ob_start();

    // Inclui o ficheiro da view que irá apresentar os dados.
    // A variável $products estará disponível neste ficheiro.
    include __DIR__ . '/../views/products/index.php';

    // Armazena o conteúdo do buffer na variável $content.
    $content = ob_get_clean();

    // Inclui o layout principal. O layout irá usar as variáveis $title e $content.
    include __DIR__ . '/../views/layout.php';

} catch (Exception $e) {
    // Tratamento de erros básico.
    // Numa aplicação real, isto seria mais sofisticado (logging, páginas de erro amigáveis).
    $title = 'Erro na Aplicação';
    $error_message = 'Ocorreu um erro inesperado: ' . $e->getMessage();

    ob_start();
    // Para simplificar, vamos apenas exibir o erro aqui em vez de criar um novo ficheiro de view de erro por agora.
    echo '<div class="alert alert-danger">';
    echo '<h4>' . htmlspecialchars($title) . '</h4>';
    echo '<p>' . htmlspecialchars($error_message) . '</p>';
    echo '</div>';
    $content = ob_get_clean();

    include __DIR__ . '/../views/layout.php';
}
