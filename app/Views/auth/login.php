<link rel="stylesheet" href="../css/style.css">
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Connexion</h1>
            <p class="text-muted">Connectez-vous à votre compte</p>
        </div>

        <form method="POST" action="/login">
            <div class="form-group">
                <label for="email">Email :</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       class="form-control">
            </div>

            <div class="form-group">
                <label for="password">Mot de passe : </label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       class="form-control">
            </div>

            <button type="submit" class="btn btn-full">Se connecter</button>
        </form>

        <div class="auth-footer">
            <p class="text-muted">Pas encore de compte ?</p>
            <a href="/register" class="btn btn-secondary btn-full">Créer un compte</a>
        </div>
    </div>
</div>
