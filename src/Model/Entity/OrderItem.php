<?php

namespace App\Model\Entity;

/**
 * Entidade que representa um item dentro de um Pedido.
 */
class OrderItem
{
    public ?int $id = null;
    public int $order_id;
    public int $product_id;
    public int $quantity;
    public float $price; // Preço por unidade no momento do pedido

    // Propriedade adicional para mostrar o nome do produto na view.
    public ?string $product_name = null;
}
