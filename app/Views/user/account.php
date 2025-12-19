<link rel="stylesheet" href="../css/style.css">

<h1>Mon Compte</h1>

<div class="account-container">
    <!-- Sidebar -->
    <aside class="account-sidebar">
        <div class="user-avatar">
            <?= strtoupper(substr($_SESSION['client']['prenom'], 0, 1)) ?>
        </div>
        <h2 class="user-name">
            <?= htmlspecialchars($_SESSION['client']['prenom'] . ' ' . $_SESSION['client']['nom']) ?>
        </h2>
        <p class="user-email">
            <?= htmlspecialchars($_SESSION['client']['email']) ?>
        </p>

        <nav class="account-menu">
            <a href="/account" class="menu-item active">Tableau de bord</a>
            <a href="/orders/history" class="menu-item"> Mes commandes</a>
            <a href="/logout" class="menu-item logout"> Déconnexion</a>
        </nav>
    </aside>

    <!-- Content -->
    <div class="account-content">
        <h2>Tableau de bord</h2>

        <!-- Statistiques -->
        <div class="order-summary">
            <div class="stat-card">
                <div class="stat-number"><?= count($orders) ?></div>
                <p>Commandes</p>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?= number_format(array_sum(array_column($orders, 'montant_total')), 2) ?> €
                </div>
                <p>Total dépensé</p>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?php 
                    $enAttente = count(array_filter($orders, fn($o) => $o['statut'] === 'en_attente' || $o['statut'] === 'payee'));
                    echo $enAttente;
                    ?>
                </div>
                <p>En cours</p>
            </div>
        </div>

        <!-- Informations personnelles -->
        <section class="personal-info">
            <h3>Informations personnelles</h3>
            <div class="info-section">
                <div class="info-row">
                    <span class="info-label">Nom complet</span>
                    <span class="info-value"><?= htmlspecialchars($_SESSION['client']['prenom'] . ' ' . $_SESSION['client']['nom']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value"><?= htmlspecialchars($_SESSION['client']['email']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Téléphone</span>
                    <span class="info-value"><?= htmlspecialchars($_SESSION['client']['telephone'] ?? 'Non renseigné') ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Adresse</span>
                    <span class="info-value"><?= htmlspecialchars($_SESSION['client']['adresse']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Ville</span>
                    <span class="info-value"><?= htmlspecialchars($_SESSION['client']['code_postal']) ?> <?= htmlspecialchars($_SESSION['client']['ville']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Pays</span>
                    <span class="info-value"><?= htmlspecialchars($_SESSION['client']['pays'] ?? 'France') ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Membre depuis</span>
                    <span class="info-value"><?= date('d/m/Y', strtotime($_SESSION['client']['date_inscription'] ?? 'now')) ?></span>
                </div>
            </div>

            <!-- Formulaire de modification des informations -->
            <details>
                <summary> Modifier mes informations</summary>
                <form method="POST" action="/user/edit-profile" class="form-edit">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Nom *</label>
                            <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($_SESSION['client']['nom']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Prénom *</label>
                            <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($_SESSION['client']['prenom']) ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_SESSION['client']['email']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="tel" name="telephone" class="form-control" value="<?= htmlspecialchars($_SESSION['client']['telephone'] ?? '') ?>" placeholder="06 12 34 56 78">
                    </div>

                    <div class="form-group">
                        <label>Adresse *</label>
                        <input type="text" name="adresse" class="form-control" value="<?= htmlspecialchars($_SESSION['client']['adresse']) ?>" required>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>Ville *</label>
                            <input type="text" name="ville" class="form-control" value="<?= htmlspecialchars($_SESSION['client']['ville']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Code postal *</label>
                            <input type="text" name="code_postal" class="form-control" value="<?= htmlspecialchars($_SESSION['client']['code_postal']) ?>" required>
                        </div>
                    </div>

                    <button type="submit" class="btn">Enregistrer les modifications</button>
                </form>
            </details>

            <!-- Formulaire de modification du mot de passe -->
            <details>
                <summary> Changer mon mot de passe</summary>
                <form method="POST" action="/user/change-password" class="form-edit">
                    <div class="form-group">
                        <label>Mot de passe actuel *</label>
                        <input type="password" name="current_password" class="form-control" required placeholder="••••••••">
                    </div>

                    <div class="form-group">
                        <label>Nouveau mot de passe *</label>
                        <input type="password" name="new_password" class="form-control" minlength="6" required placeholder="••••••••">
                        <small class="form-note">Minimum 6 caractères</small>
                    </div>

                    <div class="form-group">
                        <label>Confirmer le nouveau mot de passe *</label>
                        <input type="password" name="confirm_password" class="form-control" minlength="6" required placeholder="••••••••">
                    </div>

                    <button type="submit" class="btn">Changer le mot de passe</button>
                </form>
            </details>
        </section>

        <!-- Dernières commandes -->
        <section class="recent-orders">
            <h3> Dernières commandes</h3>
            
            <?php if (empty($orders)): ?>
                <div class="no-orders">
                    <p>Vous n'avez pas encore passé de commande.</p>
                    <a href="/products" class="btn btn-sm">Découvrir nos produits</a>
                </div>
            <?php else: ?>
                <?php foreach (array_slice($orders, 0, 5) as $order): ?>
                    <div class="order-card">
                        <div class="order-info">
                            <strong>Commande <?= htmlspecialchars($order['numero_commande']) ?></strong>
                            <p class="order-date">📅 <?= date('d/m/Y à H:i', strtotime($order['date_commande'])) ?></p>
                            <p class="order-status">
                                <?php
                                $statutLabels = [
                                    'en_attente' => ' En attente',
                                    'payee' => ' Payée',
                                    'expediee' => ' Expédiée',
                                    'livree' => ' Livrée',
                                    'annulee' => ' Annulée'
                                ];
                                echo $statutLabels[$order['statut']] ?? $order['statut'];
                                ?>
                            </p>
                        </div>
                        <div class="order-actions">
                            <p class="order-total"><?= number_format($order['montant_total'], 2) ?> €</p>
                            <a href="/orders/detail?id=<?= $order['id'] ?>" class="btn btn-sm">Voir détails →</a>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (count($orders) > 5): ?>
                    <a href="/orders/history" class="btn btn-secondary btn-full-width">
                        Voir toutes mes commandes (<?= count($orders) ?>)
                    </a>
                <?php endif; ?>
            <?php endif; ?>
        </section>

        <!-- Section avantages -->
        <section class="account-benefits">
            <h3> Vos avantages</h3>
            <ul>
                <li>Livraison gratuite sur toutes vos commandes</li>
                <li>Suivi en temps réel de vos colis</li>
                <li>Service client disponible 7j/7</li>
                <li>Satisfait ou remboursé sous 30 jours</li>
            </ul>
        </section>
    </div>
</div>
