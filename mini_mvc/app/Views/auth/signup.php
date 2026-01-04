<h2>Créer un compte</h2>

<form action="/signup" method="POST">
    <div style="margin-bottom: 15px;">
        <label for="nom">Nom complet :</label><br>
        <input type="text" name="nom" id="nom" required placeholder="Votre nom">
    </div>
    
    <div style="margin-bottom: 15px;">
        <label for="email">Email :</label><br>
        <input type="email" name="email" id="email" required placeholder="exemple@mail.com">
    </div>
    
    <div style="margin-bottom: 15px;">
        <label for="password">Mot de passe :</label><br>
        <input type="password" name="password" id="password" required placeholder="Choisissez un mot de passe">
    </div>
    
    <button type="submit" class="btn">S'inscrire</button>
</form>

<p>Déjà un compte ? <a href="/login">Connectez-vous ici</a>.</p>