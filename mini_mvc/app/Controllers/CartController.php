<?php
declare(strict_types=1);

namespace Mini\Controllers;

use Mini\Core\Controller;
use Mini\Models\Product;

class CartController extends Controller
{
    public function index(): void
    {
        // 1. Démarrer la session pour accéder au panier
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        $cart = $_SESSION['cart'] ?? [];
        $cartItems = [];
        $total = 0;

        // 2. Récupérer les détails de chaque produit
        foreach ($cart as $id => $quantity) {
            $product = Product::findById($id);
            
            if ($product) {
                // Calcul du sous-total pour cet article
                $subtotal = $product['prix'] * $quantity;
                $total += $subtotal;

                // On ajoute toutes les infos pour la vue
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal
                ];
            }
        }
        
        // 3. Envoyer les données à la vue
        $this->render('cart/index', [
            'title' => 'Mon Panier',
            'cartItems' => $cartItems,
            'total' => $total
        ]);
    }

    public function add(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        $id = $_GET['id'] ?? null;

        if ($id) {
            // Si le produit est déjà dans le panier, on augmente la quantité
            if (!isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id] = 1;
            } else {
                $_SESSION['cart'][$id]++;
            }
        }
        
        // Redirection vers la page panier
        header('Location: /panier');
        exit;
    }

    // Optionnel : Pour vider le panier
    public function clear(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['cart'] = [];
        header('Location: /panier');
        exit;
    }
}