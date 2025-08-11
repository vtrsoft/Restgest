<?php
/**
 * @var string $title O título da página.
 * @var App\Model\Entity\Order[] $orders A lista de pedidos a ser exibida.
 */
?>

<h1>Histórico de Pedidos</h1>
<p class="mb-4">Consulte todos os pedidos registados no sistema.</p>

<div class="mb-3">
    <a href="orders.php?action=create" class="btn btn-success">Registar Novo Pedido</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Data do Pedido</th>
                    <th>Estado</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="6" class="text-center">Nenhum pedido encontrado.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= htmlspecialchars((string)$order->id) ?></td>
                            <td><?= htmlspecialchars($order->customer_name) ?></td>
                            <td><?= number_format($order->total_amount, 2, ',', '.') ?> €</td>
                            <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($order->order_date))) ?></td>
                            <td>
                                <?php
                                $status_class = 'bg-secondary';
                                if ($order->status === 'completed') {
                                    $status_class = 'bg-success';
                                } elseif ($order->status === 'pending') {
                                    $status_class = 'bg-warning text-dark';
                                } elseif ($order->status === 'cancelled') {
                                    $status_class = 'bg-danger';
                                }
                                ?>
                                <span class="badge <?= $status_class ?>"><?= htmlspecialchars(ucfirst($order->status)) ?></span>
                            </td>
                            <td>
                                <a href="view_order.php?id=<?= $order->id ?>" class="btn btn-sm btn-info">Detalhes</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
