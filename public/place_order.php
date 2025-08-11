<?php

// public/place_order.php

// Processa os dados submetidos pelo formulário de criação de pedido.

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

use App\Model\Entity\Order;
use App\Model\Entity\OrderItem;
use App\Model\Repository\OrderRepository;

// Apenas permitir o método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    exit('Método não permitido.');
}

// Validação básica dos dados recebidos
if (empty($_POST['customer_name']) || empty($_POST['items'])) {
    // Redirecionar de volta com uma mensagem de erro (a ser exibida na página de criação)
    header('Location: orders.php?action=create&error=missing_data');
    exit;
}

$customerName = trim($_POST['customer_name']);
$itemsJson = $_POST['items'];
$items = json_decode($itemsJson, true);

// Validar o JSON e se o cliente tem nome
if (json_last_error() !== JSON_ERROR_NONE || empty($items) || empty($customerName)) {
    header('Location: orders.php?action=create&error=invalid_data');
    exit;
}

try {
    // Criar o objeto Order
    $order = new Order();
    $order->customer_name = $customerName;

    $totalAmount = 0;

    // Criar os objetos OrderItem
    foreach ($items as $itemData) {
        // Validação de cada item
        if (!isset($itemData['product_id'], $itemData['quantity'], $itemData['price'])) {
            throw new Exception('Dados de item inválidos.');
        }

        $orderItem = new OrderItem();
        $orderItem->product_id = (int)$itemData['product_id'];
        $orderItem->quantity = (int)$itemData['quantity'];
        $orderItem->price = (float)$itemData['price'];

        $order->items[] = $orderItem;
        $totalAmount += $orderItem->quantity * $orderItem->price;
    }

    $order->total_amount = $totalAmount;

    // Guardar o pedido na base de dados
    $orderRepository = new OrderRepository();
    if ($orderRepository->save($order)) {
        // Sucesso: redirecionar para a lista de pedidos com uma mensagem de sucesso
        header('Location: orders.php?success=order_placed');
        exit;
    } else {
        // Falha ao guardar
        throw new Exception('Não foi possível guardar o pedido na base de dados.');
    }

} catch (Exception $e) {
    // Em caso de erro, redirecionar de volta para o formulário com uma mensagem de erro
    // Numa app real, poderíamos logar o erro: error_log($e->getMessage());
    header('Location: orders.php?action=create&error=' . urlencode($e->getMessage()));
    exit;
}
