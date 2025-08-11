<?php
/**
 * @var string $title O título da página.
 * @var App\Model\Entity\Product[] $products A lista de todos os produtos disponíveis.
 */
?>

<h1>Registar Novo Pedido</h1>
<p class="mb-4">Preencha os dados abaixo para criar um novo pedido.</p>

<form action="place_order.php" method="POST" id="order-form">

    <div class="row">
        <div class="col-md-8">
            <!-- Secção de Adicionar Produtos -->
            <div class="card mb-4">
                <div class="card-header">Adicionar Produtos ao Pedido</div>
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-6">
                            <label for="product-select" class="form-label">Produto</label>
                            <select id="product-select" class="form-select">
                                <option value="">Selecione um produto...</option>
                                <?php foreach ($products as $product): ?>
                                    <option value="<?= $product->id ?>" data-price="<?= $product->price ?>" data-name="<?= htmlspecialchars($product->name) ?>">
                                        <?= htmlspecialchars($product->name) ?> (<?= number_format($product->price, 2, ',', '.') ?> €)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="quantity-input" class="form-label">Quantidade</label>
                            <input type="number" id="quantity-input" class="form-control" value="1" min="1">
                        </div>
                        <div class="col-md-3">
                            <button type="button" id="add-product-btn" class="btn btn-primary w-100">Adicionar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabela de Itens do Pedido -->
            <div class="card">
                <div class="card-header">Itens do Pedido</div>
                <div class="card-body">
                    <table class="table" id="order-items-table">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Quantidade</th>
                                <th>Preço Unit.</th>
                                <th>Subtotal</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Itens adicionados via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Resumo do Pedido -->
            <div class="card">
                <div class="card-header">Resumo do Pedido</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="customer_name" class="form-label"><strong>Nome do Cliente</strong></label>
                        <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Total:</h4>
                        <h4 class="mb-0"><span id="total-amount">0.00</span> €</h4>
                    </div>
                </div>
                <div class="card-footer">
                    <input type="hidden" name="items" id="items-input">
                    <button type="submit" class="btn btn-success btn-lg w-100">Finalizar Pedido</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const addProductBtn = document.getElementById('add-product-btn');
    const productSelect = document.getElementById('product-select');
    const quantityInput = document.getElementById('quantity-input');
    const orderItemsTableBody = document.querySelector('#order-items-table tbody');
    const totalAmountSpan = document.getElementById('total-amount');
    const itemsInput = document.getElementById('items-input');
    const orderForm = document.getElementById('order-form');

    let orderItems = {}; // Usar um objeto para facilitar a atualização de quantidades

    addProductBtn.addEventListener('click', function () {
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        if (!selectedOption.value) return;

        const productId = selectedOption.value;
        const productName = selectedOption.dataset.name;
        const productPrice = parseFloat(selectedOption.dataset.price);
        const quantity = parseInt(quantityInput.value);

        if (quantity <= 0) return;

        if (orderItems[productId]) {
            // Se o produto já existe, apenas atualiza a quantidade
            orderItems[productId].quantity += quantity;
        } else {
            // Adiciona novo produto
            orderItems[productId] = {
                name: productName,
                price: productPrice,
                quantity: quantity
            };
        }

        renderTable();
        updateTotal();
    });

    function renderTable() {
        orderItemsTableBody.innerHTML = '';
        for (const id in orderItems) {
            const item = orderItems[id];
            const subtotal = item.quantity * item.price;

            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${item.name}</td>
                <td>${item.quantity}</td>
                <td>${item.price.toFixed(2)} €</td>
                <td>${subtotal.toFixed(2)} €</td>
                <td><button type="button" class="btn btn-danger btn-sm remove-item-btn" data-id="${id}">Remover</button></td>
            `;
            orderItemsTableBody.appendChild(row);
        }

        // Adiciona event listeners para os novos botões de remover
        document.querySelectorAll('.remove-item-btn').forEach(button => {
            button.addEventListener('click', function () {
                const productId = this.dataset.id;
                delete orderItems[productId];
                renderTable();
                updateTotal();
            });
        });
    }

    function updateTotal() {
        let total = 0;
        for (const id in orderItems) {
            total += orderItems[id].quantity * orderItems[id].price;
        }
        totalAmountSpan.textContent = total.toFixed(2);
    }

    orderForm.addEventListener('submit', function (e) {
        if (Object.keys(orderItems).length === 0) {
            alert('O pedido deve ter pelo menos um item.');
            e.preventDefault();
            return;
        }

        const itemsForSubmit = [];
        for (const id in orderItems) {
            itemsForSubmit.push({
                product_id: id,
                quantity: orderItems[id].quantity,
                price: orderItems[id].price
            });
        }
        itemsInput.value = JSON.stringify(itemsForSubmit);
    });
});
</script>
