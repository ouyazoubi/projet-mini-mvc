<?php

declare(strict_types=1);

// 1. On démarre la session UNE SEULE FOIS au tout début
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Chargement de l'autoloader
require dirname(__DIR__) . '/vendor/autoload.php';

use Mini\Core\Router;

// 3. Table des routes unique (sans doublons)
$routes = [
    // Accueil et Présentation
    ['GET', '/', [Mini\Controllers\HomeController::class, 'index']],
    ['GET', '/accueil', [Mini\Controllers\HomeController::class, 'index']],
    
    // Produits
    ['GET', '/products', [Mini\Controllers\ProductController::class, 'produit']],
    ['GET', '/product', [Mini\Controllers\ProductController::class, 'show']],
    
    // Authentification
    ['GET', '/login', [Mini\Controllers\AuthController::class, 'login']],
    ['POST', '/login', [Mini\Controllers\AuthController::class, 'doLogin']],
    ['GET', '/signup', [Mini\Controllers\AuthController::class, 'signup']],
    ['POST', '/signup', [Mini\Controllers\AuthController::class, 'doSignup']],
    ['GET', '/logout', [Mini\Controllers\AuthController::class, 'logout']],
    
    // Panier
    ['GET', '/panier', [Mini\Controllers\CartController::class, 'index']],
    ['GET', '/cart/add', [Mini\Controllers\CartController::class, 'add']],
    ['GET', '/cart/clear', [Mini\Controllers\CartController::class, 'clear']],
];

// 4. Initialisation du routeur
$router = new Router($routes);

// 5. Extraction du chemin propre (sans les paramètres GET comme ?id=...)
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

// 6. Lancement de la requête
$router->dispatch($_SERVER['REQUEST_METHOD'], $uri);