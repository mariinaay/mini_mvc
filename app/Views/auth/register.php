<link rel="stylesheet" href="../css/style.css">

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Inscription</h1>
            <p class="text-muted">Créez votre compte </p>
        </div>

        <form method="POST" action="/register">
            <div class="form-row">
                <div class="form-group">
                    <label for="nom">Nom :</label>
                    <input type="text" 
                           id="nom" 
                           name="nom" 
                           class="form-control">
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom :</label>
                    <input type="text" 
                           id="prenom" 
                           name="prenom" 
                           class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email :</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       class="form-control">
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone :</label>
                <input type="tel" 
                       id="telephone" 
                       name="telephone" 
                       class="form-control">
            </div>

            <div class="form-group">
                <label for="adresse">Adresse :</label>
                <input type="text" 
                       id="adresse" 
                       name="adresse" 
                       class="form-control">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="ville">Ville :</label>
                    <input type="text" 
                           id="ville" 
                           name="ville" 
                           class="form-control">
                </div>

                <div class="form-group">
                    <label for="code_postal">Code postal :</label>
                    <input type="text" 
                           id="code_postal" 
                           name="code_postal" 
                           class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe :</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       class="form-control" 
                       required 
                       minlength="6">
                <div class="password-requirements">
                </div>
            </div>

            <div class="form-group">
                <label for="password_confirm">Confirmer le mot de passe :</label>
                <input type="password" 
                       id="password_confirm" 
                       name="password_confirm" 
                       class="form-control" 
                       required 
                       minlength="6">
            </div>

            <button type="submit" class="btn btn-full">Créer mon compte</button>
        </form>

        <div class="auth-footer">
            <p class="text-muted">Vous avez déjà un compte ?</p>
            <a href="/login" class="btn btn-secondary btn-full">Se connecter</a>
        </div>
    </div>
</div>
