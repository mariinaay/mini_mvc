<link rel="stylesheet" href="../css/style.css">

<h1> Validation de la commande</h1>

<div class="checkout-container">
    <div>
        <!-- Informations de livraison -->
        <div class="checkout-section">
            <h2> Informations de livraison</h2>
            <div class="delivery-info">
                <p><strong>Nom :</strong> <?= htmlspecialchars(\Mini\Models\Client::getFullName($_SESSION['client'])) ?></p>
                <p><strong>Email :</strong> <?= htmlspecialchars($_SESSION['client']['email']) ?></p>
                <p class="info-note">Un email de confirmation vous sera envoyé à cette adresse.</p>
            </div>
        </div>

        <!-- Récapitulatif des articles -->
        <div class="checkout-section">
            <h2> Articles commandés (<?= count($cartDetails) ?>)</h2>
            
            <?php foreach ($cartDetails as $item): ?>
                <div class="order-item">
                    <div class="order-item-info">
                        <div class="order-item-image">
                            <?php if (!empty($item['product']['image'])): ?>
                                <img src="/images/<?= htmlspecialchars($item['product']['image']) ?>" 
                                     alt="<?= htmlspecialchars($item['product']['nom']) ?>" class="product-img">
                            <?php else: ?>
                            
                            <?php endif; ?>
                        </div>
                        <div>
                            <h4><?= htmlspecialchars($item['product']['nom']) ?></h4>
                            <p class="order-item-qty"><?= $item['quantity'] ?> × <?= number_format($item['product']['prix'], 2) ?> €</p>
                        </div>
                    </div>
                    <div class="order-item-subtotal">
                        <p><?= number_format($item['subtotal'], 2) ?> €</p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Méthode de paiement -->
        <div class="checkout-section">
            <h2> Méthode de paiement</h2>
            <div class="payment-info">
                <p><strong>ℹMode démonstration</strong></p>
                <p>Aucun paiement réel ne sera effectué. Cette commande est enregistrée à titre d'exemple.</p>
            </div>
        </div>
    </div>

    <!-- Récapitulatif de commande -->
    <div class="order-summary">
        <h2> Récapitulatif</h2>
        
        <div class="summary-row">
            <span>Sous-total (<?= count($cartDetails) ?> articles)</span>
            <span><?= number_format($total, 2) ?> €</span>
        </div>
        
        <div class="summary-row">
            <span>Livraison</span>
            <span class="text-success">Gratuite</span>
        </div>
        
        <div class="summary-row">
            <span>TVA (20%)</span>
            <span><?= number_format($total * 0.20, 2) ?> €</span>
        </div>
        
        <div class="summary-row summary-total">
            <span>Total TTC</span>
            <span><?= number_format($total * 1.20, 2) ?> €</span>
        </div>

        <form method="POST" action="/orders/process">
            <button type="submit" class="btn btn-full"> Confirmer la commande</button>
        </form>

        <a href="/cart" class="btn btn-secondary btn-full">Modifier mon panier</a>

        <div class="checkout-guarantees">
            <p>Paiement sécurisé</p>
            <p>Livraison gratuite</p>
            <p>Satisfait ou remboursé</p>
        </div>
    </div>
</div>
