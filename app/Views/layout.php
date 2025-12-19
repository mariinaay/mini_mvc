<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="../css/style.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'E-Commerce' ?></title>
   
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <div class="nav-brand">   E-Commerce</div>
                <div class="nav-links">
                    <a href="/">Accueil</a>
                    <a href="/products">Produits</a>
                    <a href="/cart">
                        Panier 
                        <?php 
                        $cartCount = \Mini\Models\Cart::count();
                        if ($cartCount > 0): 
                        ?>
                            (<?= $cartCount ?>)
                        <?php endif; ?>
                    </a>
                    
                    <?php if (isset($_SESSION['client'])): ?>
                        <a href="/account">Mon compte</a>
                        <a href="/orders/history">Mes commandes</a>
                        <a href="/logout">Déconnexion</a>
                    <?php else: ?>
                        <a href="/login">Connexion</a>
                        <a href="/register">Inscription</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <?php 
            // Messages flash
            if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($_SESSION['success']); ?>
                    <?php unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?= htmlspecialchars($_SESSION['error']); ?>
                    <?php unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <!-- Le contenu de la page sera injecté ici -->
            <?= $content ?>
        </div>
    </main>

    <footer>
    <div class="footer-top">
        <div class="footer-container container">
            
            <!-- Section 1 : Logo / Nom -->
            <div class="footer-section">
                <h3>E-Commerce</h3>
                <p class="footer-tagline">Votre boutique en ligne préférée</p>
            </div>

            <!-- Section 2 : Contact -->
            <div class="footer-section">
                <p>Contactez-nous :</p>
                <p>✉️ Email : e-commerce@gmail.com</p>
                <p>📞 Téléphone : 01 23 45 67 89</p>
                <p>📍 Adresse : Louis Aragon</p>
            </div>

    

            <!-- Section 4 : Réseaux sociaux -->
            <div class="footer-section">
                <p>Suivez-nous :</p>
                <p>
                    <p>👍 Facebook</p>
                    <p>🐦 Twitter</p>
                    <p>📸 Instagram</p>
                </p>
            </div>
        </div>
    </div>


</footer>

</body>
</html>