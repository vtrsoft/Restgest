<?php

namespace App\Model\Repository;

use App\Database;
use App\Model\Entity\Order;
use App\Model\Entity\OrderItem;
use PDO;
use Exception;

/**
 * Repositório para a entidade Pedido.
 * Lida com as operações de base de dados para os pedidos e os seus itens.
 */
class OrderRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Encontra todos os pedidos.
     * Para simplicidade, esta função não carrega os itens de cada pedido.
     *
     * @return Order[]
     */
    public function findAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM orders ORDER BY order_date DESC');
        return $stmt->fetchAll(PDO::FETCH_CLASS, Order::class);
    }

    /**
     * Guarda um pedido e os seus itens na base de dados usando uma transação.
     *
     * @param Order $order
     * @return bool Retorna true em caso de sucesso, false em caso de falha.
     */
    public function save(Order $order): bool
    {
        $this->db->beginTransaction();

        try {
            // 1. Inserir o pedido principal
            $stmt = $this->db->prepare(
                'INSERT INTO orders (customer_name, total_amount, status, order_date)
                 VALUES (:customer_name, :total_amount, :status, NOW())'
            );

            $stmt->bindValue(':customer_name', $order->customer_name);
            $stmt->bindValue(':total_amount', $order->total_amount);
            $stmt->bindValue(':status', $order->status);
            $stmt->execute();

            // Obter o ID do pedido que acabámos de inserir
            $orderId = $this->db->lastInsertId();

            // 2. Inserir cada item do pedido
            $itemStmt = $this->db->prepare(
                'INSERT INTO order_items (order_id, product_id, quantity, price)
                 VALUES (:order_id, :product_id, :quantity, :price)'
            );

            foreach ($order->items as $item) {
                $itemStmt->bindValue(':order_id', $orderId);
                $itemStmt->bindValue(':product_id', $item->product_id);
                $itemStmt->bindValue(':quantity', $item->quantity);
                $itemStmt->bindValue(':price', $item->price);
                $itemStmt->execute();
            }

            // Se tudo correu bem, confirma a transação
            $this->db->commit();
            return true;

        } catch (Exception $e) {
            // Se algo correu mal, reverte a transação
            $this->db->rollBack();
            // Numa aplicação real, o erro deveria ser registado (logged).
            // Lançar a exceção permite que o controlador a capture se necessário.
            error_log('Erro ao guardar o pedido: ' . $e->getMessage());
            return false;
        }
    }
}
