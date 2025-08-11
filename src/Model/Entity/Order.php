<?php

namespace App\Model\Entity;

use DateTime;

/**
 * Entidade que representa um Pedido.
 */
class Order
{
    public ?int $id = null;
    public string $customer_name;
    public float $total_amount = 0.0;
    public ?string $order_date = null; // Usar string para simplicidade com o formato do MySQL
    public string $status = 'pending';

    /**
     * Array de itens do pedido.
     * @var OrderItem[]
     */
    public array $items = [];
}
