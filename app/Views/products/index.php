<link rel="stylesheet" href="../css/style.css">

<h1> 🛍️ Nos Produits</h1>

<!-- Filtres -->
<div class="filters">
    <form method="GET" action="/products">
        <div class="filter-row">
            <div class="filter-group">
                <label>Rechercher</label>
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Nom du produit..." 
                       value="<?= htmlspecialchars($searchTerm ?? '') ?>">
            </div>
            
            <div class="filter-group">
                <label>Catégorie</label>
                <select name="category" class="form-control">
                    <option value="">Toutes les catégories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>" 
                                <?= ($currentCategory == $category['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
        
            </div>
            
            <div class="filter-group filter-actions">
                <button type="submit" class="btn">Filtrer</button>
                <a href="/products" class="btn btn-secondary">Réinitialiser</a>
            </div>
        </div>
    </form>
</div>

<!-- Résultats -->
<p class="products-count">
    <?= count($products) ?> produit(s) trouvé(s)
</p>

<?php if (empty($products)): ?>
    <div class="card no-products">
        <p>Aucun produit trouvé.</p>
        <a href="/products" class="btn">Voir tous les produits</a>
    </div>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <div class="product-image2">
                    <?php if (!empty($product['image_url'])): ?>
                        <img src="/images/<?= htmlspecialchars($product['image_url']) ?>" 
                             alt="<?= htmlspecialchars($product['nom']) ?>">
                    <?php else: ?>
                        
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <?php if (!empty($product['categorie_nom'])): ?>
                        <span class="badge"><?= htmlspecialchars($product['categorie_nom']) ?></span>
                    <?php endif; ?>
                    
                    <h3><?= htmlspecialchars($product['nom']) ?></h3>
                    <p class="product-description">
                        <?= htmlspecialchars(substr($product['description'] ?? '', 0, 80)) ?>...
                    </p>
                    <p class="product-price"><?= number_format($product['prix'], 2) ?> €</p>
                    
                    <?php if ($product['stock'] > 0): ?>
                        <span class="badge badge-success">En stock (<?= $product['stock'] ?>)</span>
                        <a href="/products/detail?id=<?= $product['id'] ?>" class="btn btn-sm btn-details">
                            Voir les détails
                        </a>
                    <?php else: ?>
                        <span class="badge badge-danger">Rupture de stock</span>
                        <button class="btn btn-sm btn-details" disabled>
                            Indisponible
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
