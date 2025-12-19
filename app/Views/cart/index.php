<link rel="stylesheet" href="../css/style.css">

<h1>🛒 Mon Panier</h1>

<?php if (empty($cartDetails)): ?>
    <div class="cart-empty">
        <div class="cart-empty-card">


            <h2>Votre panier est vide</h2>
            <p>Découvrez nos produits et ajoutez-les à votre panier.</p>

            <a href="/products" class="btn btn-secondary btn-full">
                Voir les produits
            </a>
        </div>
    </div>
<?php else: ?>

    <div class="cart-container">
        <div class="cart-items">
            <div class="cart-header">
                <h2><?= count($cartDetails) ?> article(s) dans le panier</h2>
                <form method="POST" action="/cart/clear" onsubmit="return confirm('Vider tout le panier ?');">
                    <button type="submit" class="btn btn-danger btn-sm">Vider le panier</button>
                </form>
            </div>

            <?php foreach ($cartDetails as $item): ?>
                <div class="cart-item">
                    <div class="cart-item-image">
                        <?php if (!empty($item['product']['image_url'])): ?>
                            <img src="/images/<?= htmlspecialchars($item['product']['image_url']) ?>" 
                                 alt="<?= htmlspecialchars($item['product']['nom']) ?>" class="product-image2">
                        <?php endif; ?>
                    </div>

                    <div class="cart-item-details">
                        <a href="/products?id=<?= $item['product']['id'] ?>" class="cart-item-name">
                            <?= htmlspecialchars($item['product']['nom']) ?>
                        </a>
                        <p>Prix unitaire : <?= number_format($item['product']['prix'], 2) ?> €</p>

                        <form method="POST" action="/cart/update" class="update-quantity-form">
                            <input type="hidden" name="product_id" value="<?= $item['product']['id'] ?>">
                            <div class="quantity-control">
                                <label>Quantité :</label>
                                <input type="number" 
                                       name="quantity" 
                                       value="<?= $item['quantity'] ?>" 
                                       min="0" 
                                       max="<?= $item['product']['stock'] ?>">
                                <button type="submit" class="btn btn-sm">Mettre à jour</button>
                            </div>
                        </form>

                        <p class="cart-item-subtotal"><?= number_format($item['subtotal'], 2) ?> €</p>

                        <form method="POST" action="/cart/remove" onsubmit="return confirm('Supprimer cet article ?');">
                            <input type="hidden" name="product_id" value="<?= $item['product']['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="cart-summary">
            <h2>Récapitulatif</h2>
            
            <div class="summary-row">
                <span>Sous-total</span>
                <span><?= number_format($total, 2) ?> €</span>
            </div>
            
            <div class="summary-row">
                <span>Livraison</span>
                <span>Gratuite</span>
            </div>
            
            <div class="summary-row summary-total">
                <span>Total</span>
                <span><?= number_format($total, 2) ?> €</span>
            </div>

            <?php if (isset($_SESSION['user'])): ?>
                <a href="/orders/checkout" class="btn btn-full">Valider la commande</a>
            <?php else: ?>
                <p>Vous devez être connecté pour commander</p>
                <a href="/login" class="btn btn-full">Se connecter</a>
            <?php endif; ?>

            <a href="/products" class="btn btn-secondary btn-full">Continuer mes achats</a>
        </div>
    </div>
<?php endif; ?>
