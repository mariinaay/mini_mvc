<link rel="stylesheet" href="../css/style.css">

<h1> Historique de mes commandes</h1>

<?php if (empty($orders)): ?>
    <div class="card no-orders">
        <p class="no-orders-title"> Aucune commande</p>
        <p class="no-orders-text">Vous n'avez pas encore passé de commande.</p>
        <a href="/products" class="btn">Découvrir nos produits</a>
    </div>
<?php else: ?>
    <p class="orders-count">
        Vous avez passé <?= count($orders) ?> commande(s)
    </p>

    <div class="orders-container">
        <?php foreach ($orders as $order): ?>
            <div class="order-card">
                <div class="order-header">
                    <div class="order-info">
                        <h2>Commande #<?= $order['id'] ?></h2>
                        <p class="order-date"> <?= date('d/m/Y à H:i', strtotime($order['created_at'])) ?></p>
                    </div>
                    <div class="order-summary">
                        <?php
                        $statusClass = 'status-pending';
                        $statusIcon = '⏳';
                        
                        if ($order['statut'] === 'livrée') {
                            $statusClass = 'status-completed';
                            $statusIcon = '✅';
                        } elseif ($order['statut'] === 'annulée') {
                            $statusClass = 'status-cancelled';
                            $statusIcon = '❌';
                        }
                        ?>
                        <span class="order-status <?= $statusClass ?>">
                            <?= $statusIcon ?> <?= htmlspecialchars(ucfirst($order['statut'])) ?>
                        </span>
                        <p class="order-total"><?= number_format($order['total'], 2) ?> €</p>
                    </div>
                </div>

                <div class="order-footer">
                    <div class="payment-status">
                        <p>💳 Paiement effectué</p>
                        <?php if ($order['statut'] === 'en attente'): ?>
                            <p class="status-pending"> En préparation</p>
                        <?php elseif ($order['statut'] === 'livrée'): ?>
                            <p class="status-completed">Commande livrée</p>
                        <?php endif; ?>
                    </div>
                    <div class="order-actions">
                        <a href="/orders/detail?id=<?= $order['id'] ?>" class="btn btn-sm">
                            Voir les détails
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
