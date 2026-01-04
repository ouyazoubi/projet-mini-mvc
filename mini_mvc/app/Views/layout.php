<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? htmlspecialchars($title) : 'App' ?></title>
</head>
<body>

<header>
    <h1><?= isset($title) ? htmlspecialchars($title) : 'App' ?></h1>
    
    <nav>
        <a href="/accueil">Accueil</a>
        
        <?php if (isset($_SESSION['user'])): ?>
            <span>Bienvenue, <?= htmlspecialchars($_SESSION['user']['nom']) ?></span>
            <a href="/logout">Déconnexion</a>
        <?php else: ?>
            <a href="/login">Connexion</a>
            <a href="/signup">Inscription</a>
        <?php endif; ?>
    </nav>
</header>

<main>
    <?= $content ?>
</main>

</body>
</html>