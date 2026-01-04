<?php
declare(strict_types=1);

namespace Mini\Controllers;

use Mini\Core\Controller;
use Mini\Models\Product;

class ProductController extends Controller
{
    public function show(): void
    {
        // 1. Récupérer l'ID depuis l'URL (ex: product?id=1)
        $id = $_GET['id'] ?? 0;
        
        // 2. Chercher le produit en BDD
        $product = Product::findById($id);

        // 3. Si le produit n'existe pas, redirection vers l'accueil
        if (!$product) {
            header('Location: /');
            exit;
        }

        // 4. Afficher la vue (CORRECTION ICI : on utilise 'nom' au lieu de 'name')
        $this->render('product/detail', [
            'title' => $product['nom'], 
            'product' => $product
        ]);
    }
}