<?php
/**
 * @var string $title O título da página.
 * @var App\Model\Entity\Product[] $products A lista de produtos a ser exibida.
 */
?>

<h1>Lista de Produtos</h1>
<p class="mb-4">Aqui pode ver e gerir os produtos do seu estabelecimento.</p>

<div class="mb-3">
    <a href="add_product.php" class="btn btn-success">Adicionar Novo Produto</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Preço</th>
                    <th>Categoria</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="6" class="text-center">Nenhum produto encontrado.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$product->id) ?></td>
                            <td><?= htmlspecialchars($product->name) ?></td>
                            <td><?= htmlspecialchars($product->description ?? 'N/A') ?></td>
                            <td><?= number_format($product->price, 2, ',', '.') ?> €</td>
                            <td><?= htmlspecialchars($product->category_name ?? 'Sem categoria') ?></td>
                            <td>
                                <a href="edit_product.php?id=<?= $product->id ?>" class="btn btn-sm btn-primary">Editar</a>
                                <a href="delete_product.php?id=<?= $product->id ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem a certeza que deseja apagar este produto?');">Apagar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
