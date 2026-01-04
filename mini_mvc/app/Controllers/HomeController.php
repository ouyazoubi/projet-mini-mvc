<?php
declare(strict_types=1);
namespace Mini\Controllers;

use Mini\Core\Controller;
use Mini\Models\Product;

final class HomeController extends Controller
{
    public function index(): void
    {
        // On récupère les produits avec le nom de la catégorie pour un meilleur affichage
        $products = Product::findAllWithCategoryName();

        $this->render('home/index', [
            'title' => 'Accueil - AudioStore', // Changement du titre
            'products' => $products
        ]);
    }
}