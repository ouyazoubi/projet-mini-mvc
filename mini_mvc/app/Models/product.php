<?php
namespace Mini\Models;

use Mini\Core\Database;
use PDO;

class Product
{
    /**
     * Récupère tous les produits de la table 'produit'
     */
    public static function findAll()
    {
        $pdo = Database::getPDO();
        // Requête simple sur la nouvelle structure
        $stmt = $pdo->query("SELECT * FROM produit");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère un produit par son ID
     */
    public static function findById($id)
    {
        $pdo = Database::getPDO();
        $stmt = $pdo->prepare("SELECT * FROM produit WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
     /**
     * Récupère les produits avec le nom de leur catégorie (Jointure)
     * Utile pour afficher "Catégorie : Sans fil" au lieu de "Catégorie : 1"
     */
    public static function findAllWithCategoryName()
    {
        $pdo = Database::getPDO();
        $sql = "SELECT p.*, c.nom AS nom_categorie 
                FROM produit p 
                LEFT JOIN categorie c ON p.categorie_id = c.id";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}