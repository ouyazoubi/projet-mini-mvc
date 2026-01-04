<h2>Connexion</h2>

<form action="/login" method="POST">
    <div style="margin-bottom: 15px;">
        <label for="email">Email :</label><br>
        <input type="email" name="email" id="email" required>
    </div>
    <div style="margin-bottom: 15px;">
        <label for="password">Mot de passe :</label><br>
        <input type="password" name="password" id="password" required>
    </div>
    <button type="submit">Se connecter</button>
</form>

<p>Pas encore de compte ? <a href="/signup">Inscrivez-vous ici</a>.</p>