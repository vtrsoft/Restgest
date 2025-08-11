<?php

namespace App\Model\Repository;

use App\Database;
use App\Model\Entity\Product;
use PDO;

/**
 * Repositório para a entidade Produto.
 * Lida com todas as operações de base de dados para os produtos.
 */
class ProductRepository
{
    private PDO $db;

    public function __construct()
    {
        // Obtém a ligação à base de dados
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Encontra todos os produtos, juntando o nome da categoria.
     *
     * @return Product[]
     */
    public function findAll(): array
    {
        $query = '
            SELECT p.*, c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            ORDER BY p.name ASC
        ';

        $stmt = $this->db->query($query);

        $products = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $product = new Product();
            $product->id = (int)$row['id'];
            $product->name = $row['name'];
            $product->description = $row['description'];
            $product->price = (float)$row['price'];
            $product->category_id = (int)$row['category_id'];
            $product->category_name = $row['category_name'];
            $products[] = $product;
        }

        return $products;
    }

    // Futuramente, outros métodos como find($id), save(Product $product), e delete($id) podem ser adicionados aqui.
}
