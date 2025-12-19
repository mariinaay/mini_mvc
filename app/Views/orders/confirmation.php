<link rel="stylesheet" href="../css/style.css">

<div class="confirmation-card">
    <div class="success-icon"></div>
    
    <h1 class="confirmation-title">Commande confirmée !</h1>
    
    <p class="confirmation-message">
        Merci pour votre commande. Un email de confirmation a été envoyé à<br>
        <strong><?= htmlspecialchars($order['user_email']) ?></strong>
    </p>

    <div class="order-number">
         Commande n° <?= $order['id'] ?>
    </div>

    <div class="order-details">
        <h2>Détails de la commande</h2>
        
        <div class="detail-row">
            <span><strong>Date :</strong></span>
            <span><?= date('d/m/Y à H:i', strtotime($order['created_at'])) ?></span>
        </div>
        
        <div class="detail-row">
            <span><strong>Statut :</strong></span>
            <span class="order-status">
                <?= htmlspecialchars(ucfirst($order['statut'])) ?>
            </span>
        </div>
        
        <div class="detail-row">
            <span><strong>Nombre d'articles :</strong></span>
            <span><?= count($orderDetails) ?></span>
        </div>
        
        <div class="detail-row total-row">
            <span>Total TTC :</span>
            <span><?= number_format($order['total'], 2) ?> €</span>
        </div>
    </div>

    <div class="delivery-estimate">
        <strong>Livraison estimée :</strong> 3-5 jours ouvrés
    </div>

    <h3>Articles commandés</h3>
    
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
                    <strong><?= htmlspecialchars($item['product_nom']) ?></strong>
                    <p><?= $item['quantite'] ?> × <?= number_format($item['prix_unitaire'], 2) ?> €</p>
                </div>
            </div>
            <div class="order-item-total">
                <?= number_format($item['quantite'] * $item['prix_unitaire'], 2) ?> €
            </div>
        </div>
    <?php endforeach; ?>

    <div class="confirmation-actions">
        <a href="/orders/history" class="btn">Voir mes commandes</a>
        <a href="/products" class="btn btn-secondary">Continuer mes achats</a>
    </div>
</div>
