<link rel="stylesheet" href="../css/style.css">

<div class="order-detail-container">
    <div class="back-link">
        <a href="/orders/history">← Retour à mes commandes</a>
    </div>

    <div class="order-info-card">
        <div class="order-header">
            <div>
                <h1>Commande #<?= $order['id'] ?></h1>
                <p class="order-date"> Passée le <?= date('d/m/Y à H:i', strtotime($order['created_at'])) ?></p>
            </div>
            <div>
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
            </div>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <strong> Client</strong>
                <p class="client-name"><?= htmlspecialchars($order['user_nom']) ?></p>
                <p class="client-email"><?= htmlspecialchars($order['user_email']) ?></p>
            </div>

            <div class="info-item">
                <strong> Montant total</strong>
                <p class="order-total"><?= number_format($order['total'], 2) ?> €</p>
                <p class="order-total-note">TTC, livraison incluse</p>
            </div>
        </div>

        <?php if ($order['statut'] === 'en attente'): ?>
            <div class="status-message pending">
                <strong> En cours de traitement</strong>
                <p>Votre commande est en cours de préparation. Livraison estimée sous 3-5 jours ouvrés.</p>
            </div>
        <?php elseif ($order['statut'] === 'livrée'): ?>
            <div class="status-message delivered">
                <strong> Commande livrée</strong>
                <p>Cette commande a été livrée avec succès.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="order-info-card">
        <h2> Articles commandés (<?= count($orderDetails) ?>)</h2>

        <?php foreach ($orderDetails as $item): ?>
            <div class="order-item">
                <div class="order-item-info">
                    <div class="order-item-image">
                        <?php if (!empty($item['image'])): ?>
                            <img src="/images/<?= htmlspecialchars($item['image']) ?>" 
                                 alt="<?= htmlspecialchars($item['product_nom']) ?>" class="product-img">
                        <?php else: ?>
                            
                        <?php endif; ?>
                    </div>
                    <div class="order-item-text">
                        <h3><?= htmlspecialchars($item['product_nom']) ?></h3>
                        <?php if (!empty($item['description'])): ?>
                            <p class="item-description"><?= htmlspecialchars(substr($item['description'], 0, 100)) ?>...</p>
                        <?php endif; ?>
                        <p class="item-quantity">
                            Quantité : <strong><?= $item['quantite'] ?></strong> × <?= number_format($item['prix_unitaire'], 2) ?> €
                        </p>
                    </div>
                </div>
                <div class="order-item-total">
                    <?= number_format($item['quantite'] * $item['prix_unitaire'], 2) ?> €
                </div>
            </div>
        <?php endforeach; ?>

        <div class="order-total-summary">
            <div class="total-row">
                <span>Total de la commande :</span>
                <span><?= number_format($order['total'], 2) ?> €</span>
            </div>
        </div>
    </div>

    <div class="order-actions">
        <a href="/products" class="btn btn-secondary">Continuer mes achats</a>
    </div>
</div>
