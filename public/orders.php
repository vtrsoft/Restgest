<?php

// public/orders.php

// Lida com a exibição da lista de pedidos e do formulário de criação de pedido.

if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
} else {
    // Fallback de inclusão manual
    require_once __DIR__ . '/../src/Database.php';
    require_once __DIR__ . '/../src/Model/Entity/Product.php';
    require_once __DIR__ . '/../src/Model/Repository/ProductRepository.php';
    require_once __DIR__ . '/../src/Model/Entity/Order.php';
    require_once __DIR__ . '/../src/Model/Entity/OrderItem.php';
    require_once __DIR__ . '/../src/Model/Repository/OrderRepository.php';
}

use App\Model\Repository\OrderRepository;
use App\Model\Repository\ProductRepository;

// Roteamento simples baseado no parâmetro 'action'
$action = $_GET['action'] ?? 'index';

try {
    if ($action === 'create') {
        // Ação para exibir o formulário de criação de pedido
        $productRepository = new ProductRepository();
        $products = $productRepository->findAll();

        $title = 'Registar Novo Pedido';

        ob_start();
        include __DIR__ . '/../views/orders/create.php';
        $content = ob_get_clean();

    } else {
        // Ação padrão: exibir a lista de todos os pedidos
        $orderRepository = new OrderRepository();
        $orders = $orderRepository->findAll();

        $title = 'Histórico de Pedidos';

        ob_start();
        include __DIR__ . '/../views/orders/index.php';
        $content = ob_get_clean();
    }

    // Inclui o layout principal que renderiza o conteúdo
    include __DIR__ . '/../views/layout.php';

} catch (Exception $e) {
    // Tratamento de erros
    $title = 'Erro';
    $error_message = 'Ocorreu um erro: ' . $e->getMessage();

    ob_start();
    echo '<div class="alert alert-danger"><h4>' . htmlspecialchars($title) . '</h4><p>' . htmlspecialchars($error_message) . '</p></div>';
    $content = ob_get_clean();

    include __DIR__ . '/../views/layout.php';
}
