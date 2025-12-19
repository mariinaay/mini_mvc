<link rel="stylesheet" href="../css/style.css">

<div class="back-link">
    <a href="/products">← Retour aux produits</a>
</div>

<div class="product-detail">
    <div class="product-image-large">
        <?php if (!empty($product['image_url'])): ?>
            <img src="/images/<?= htmlspecialchars($product['image_url']) ?>" 
                 alt="<?= htmlspecialchars($product['nom']) ?>">
        <?php else: ?>

            
        <?php endif; ?>
    </div>

    <div class="product-details">
        <?php if (!empty($product['categorie_nom'])): ?>
            <span class="product-category">
                <?= htmlspecialchars($product['categorie_nom']) ?>
            </span>
        <?php endif; ?>

        <h1 class="product-title"><?= htmlspecialchars($product['nom']) ?></h1>

        <p class="product-description">
            <?= nl2br(htmlspecialchars($product['description'] ?? 'Aucune description disponible.')) ?>
        </p>

        <p class="product-price-large"><?= number_format($product['prix'], 2) ?> €</p>

        <?php if ($product['stock'] > 0): ?>
            <div class="product-stock in-stock">
                 En stock (<?= $product['stock'] ?> disponible<?= $product['stock'] > 1 ? 's' : '' ?>)
            </div>

            <form method="POST" action="/cart/add" class="add-to-cart-form">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

                <div class="quantity-selector">
                    <label for="quantity">Quantité: </label>
                    <input type="number" 
                           id="quantity" 
                           name="quantity" 
                           class="quantity-input" 
                           value="1" 
                           min="1" 
                           max="<?= $product['stock'] ?>">
                </div>

                <button type="submit" class="btn add-to-cart-btn">
                    🛒 Ajouter au panier
                </button>
            </form>
        <?php else: ?>
            <div class="product-stock out-of-stock">
                 Produit en rupture de stock
            </div>
            <button class="btn add-to-cart-btn" disabled>
                Indisponible
            </button>
        <?php endif; ?>

        <div class="product-extra-info">
            <h3> Informations complémentaires</h3>
            <ul>
                <li><strong>Référence :</strong> #<?= $product['id'] ?></li>
                <li><strong>Prix unitaire :</strong> <?= number_format($product['prix'], 2) ?> €</li>
                <li><strong>Disponibilité :</strong> <?= $product['stock'] > 0 ? 'En stock' : 'Rupture de stock' ?></li>
            </ul>
        </div>
    </div>
</div>
