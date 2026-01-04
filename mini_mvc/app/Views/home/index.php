<div style="text-align: center; margin-bottom: 40px;">
    <h1>Bienvenue sur AudioStore</h1>
    <p>Découvrez notre sélection des meilleurs casques audio du moment.</p>
</div>

<div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 30px; padding: 20px;">
    <?php if (!empty($products)) : ?>
        <?php foreach ($products as $product) : ?>
            <div class="product-card" style="border: 1px solid #eee; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: transform 0.2s; background: white;">
                
                <div style="height: 250px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #f8f9fa;">
                    <img src="<?= htmlspecialchars($product['image_url']) ?>" 
                         alt="<?= htmlspecialchars($product['nom']) ?>" 
                         style="width: 100%; height: 100%; object-fit: contain; padding: 10px;">
                </div>
                
                <div style="padding: 20px;">
                    <?php if(isset($product['nom_categorie'])): ?>
                     <small style="color: #6c757d; font-weight: 600; text-transform: uppercase; font-size: 0.8em;"><?= htmlspecialchars($product['nom_categorie']) ?></small>
                    <?php endif; ?>

                    <h3 style="margin: 10px 0; font-size: 1.2em;"><?= htmlspecialchars($product['nom']) ?></h3>
                    
                    <p style="font-weight: bold; color: #007bff; font-size: 1.3em; margin-bottom: 15px;">
                        <?= number_format($product['prix'], 2, ',', ' ') ?> €
                    </p>
                    
                    <p style="font-size: 0.9em; margin-bottom: 15px; color: <?= $product['stock'] > 5 ? '#28a745' : ($product['stock'] > 0 ? '#ffc107' : '#dc3545') ?>;">
                        <?php if($product['stock'] > 5): ?>
                            <i class="fa fa-check-circle"></i> En stock
                        <?php elseif($product['stock'] > 0): ?>
                            <i class="fa fa-exclamation-circle"></i> Plus que <?= $product['stock'] ?> en stock !
                        <?php else: ?>
                            <i class="fa fa-times-circle"></i> Rupture de stock
                        <?php endif; ?>
                    </p>

                    <a href="/product?id=<?= $product['id'] ?>" 
                       style="display: block; width: 100%; padding: 12px; background-color: #2c3e50; color: white; text-align: center; text-decoration: none; border-radius: 6px; font-weight: bold; transition: background-color 0.2s;">
                       Voir les détails
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <p style="grid-column: 1 / -1; text-align: center;">Aucun produit disponible pour le moment.</p>
    <?php endif; ?>
</div>

<style>
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.1) !important;
    }
</style>