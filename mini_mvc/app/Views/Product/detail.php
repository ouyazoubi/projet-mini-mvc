<div style="max-width: 800px; margin: 0 auto; padding: 20px;">
    <a href="/" style="text-decoration: none; color: #666; margin-bottom: 20px; display: inline-block;">
        <i class="fa fa-arrow-left"></i> Retour à la boutique
    </a>

    <div class="product-detail" style="display: flex; gap: 40px; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
        
        <div style="flex: 1;">
            <img src="<?= htmlspecialchars($product['image_url']) ?>" 
                 alt="<?= htmlspecialchars($product['nom']) ?>" 
                 style="width: 100%; border-radius: 8px; border: 1px solid #eee;">
        </div>

        <div style="flex: 1;">
            <h1 style="margin-top: 0;"><?= htmlspecialchars($product['nom']) ?></h1>
            
            <p style="font-size: 1.5em; color: #007bff; font-weight: bold; margin: 10px 0;">
                <?= number_format($product['prix'], 2, ',', ' ') ?> €
            </p>

            <p style="line-height: 1.6; color: #555;">
                <?= nl2br(htmlspecialchars($product['description'])) ?>
            </p>

            <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                <p style="margin-bottom: 15px;">
                    <?php if ($product['stock'] > 0): ?>
                        <span style="color: green;">✔ En stock (<?= $product['stock'] ?> disponibles)</span>
                    <?php else: ?>
                        <span style="color: red;">✖ Rupture de stock</span>
                    <?php endif; ?>
                </p>

                <?php if ($product['stock'] > 0): ?>
                    <form action="/cart/add" method="GET">
                        <input type="hidden" name="id" value="<?= $product['id'] ?>">
                        <button type="submit" 
                                style="background-color: #28a745; color: white; border: none; padding: 15px 30px; font-size: 1.1em; border-radius: 5px; cursor: pointer; width: 100%; transition: background 0.3s;">
                            Ajouter au panier
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>