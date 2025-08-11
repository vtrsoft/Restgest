<?php

namespace App\Model\Entity;

/**
 * Classe que representa a entidade Produto.
 * É um objeto simples (POPO) para carregar os dados de um produto.
 */
class Product
{
    public ?int $id = null;
    public string $name;
    public ?string $description = null;
    public float $price;
    public int $category_id;

    // Esta propriedade pode ser preenchida a partir de um JOIN com a tabela de categorias.
    public ?string $category_name = null;
}
