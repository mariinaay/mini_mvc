<link rel="stylesheet" href="../css/style.css">

<section class="hero">
    <h1> Bienvenue sur notre boutique en ligne</h1>
    <p>Découvrez nos meilleurs produits à prix imbattables</p>
    <a href="/products" class="btn">Voir tous les produits</a>
</section>

<section>
    <h2 class="section-title"> Produits en vedette</h2>
    
    <?php if (empty($products)): ?>
        <div class="card card-empty">
            <p>Aucun produit disponible pour le moment.</p>
            <p>Revenez bientôt pour découvrir nos nouveautés !</p>
        </div>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image3">
                        <?php if (!empty($product['image_url'])): ?>
                            <img src="/images/<?= htmlspecialchars($product['image_url']) ?>" 
                                 alt="<?= htmlspecialchars($product['nom']) ?>" class="product-img">
                        <?php else: ?>
                            
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <?php if (!empty($product['categorie_nom'])): ?>
                            <span class="product-category"><?= htmlspecialchars($product['categorie_nom']) ?></span>
                        <?php endif; ?>
                        
                        <h3><?= htmlspecialchars($product['nom']) ?></h3>
                        <p class="product-description">
                            <?= htmlspecialchars(substr($product['description'] ?? '', 0, 80)) ?>...
                        </p>
                        <p class="product-price"><?= number_format($product['prix'], 2) ?> €</p>
                        
                        <?php if ($product['stock'] > 0): ?>
                            <a href="/products/detail?id=<?= $product['id'] ?>" class="btn btn-sm btn-full">Voir les détails</a>
                        <?php else: ?>
                            <button class="btn btn-sm btn-full disabled" disabled>Rupture de stock</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php if (!empty($categories)): ?>
<section class="categories-section">
    <h2 class="section-title">Nos catégories</h2>
    <div class="categories-grid">
        <?php foreach ($categories as $category): ?>
            <a href="/products?category=<?= $category['id'] ?>" class="card category-card">
                <h3><?= htmlspecialchars($category['nom']) ?></h3>
                <?php if (!empty($category['description'])): ?>
                    <p class="category-description"><?= htmlspecialchars($category['description']) ?></p>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
