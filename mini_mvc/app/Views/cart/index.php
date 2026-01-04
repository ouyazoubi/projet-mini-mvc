<div style="max-width: 900px; margin: 0 auto; padding: 20px;">
    <h1>Mon Panier</h1>

    <?php if (empty($cartItems)) : ?>
        <div style="text-align: center; padding: 50px; background: #f9f9f9; border-radius: 10px;">
            <p style="font-size: 1.2em;">Votre panier est vide.</p>
            <a href="/" style="display: inline-block; margin-top: 10px; padding: 10px 20px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px;">
                Retourner à la boutique
            </a>
        </div>
    <?php else : ?>
        
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
            <thead>
                <tr style="background: #f1f1f1; text-align: left;">
                    <th style="padding: 15px;">Produit</th>
                    <th style="padding: 15px;">Prix</th>
                    <th style="padding: 15px;">Quantité</th>
                    <th style="padding: 15px;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cartItems as $item) : ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px; display: flex; align-items: center; gap: 15px;">
                            <img src="<?= htmlspecialchars($item['product']['image_url']) ?>" 
                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
                            <span style="font-weight: bold;"><?= htmlspecialchars($item['product']['nom']) ?></span>
                        </td>
                        
                        <td style="padding: 15px;">
                            <?= number_format($item['product']['prix'], 2, ',', ' ') ?> €
                        </td>
                        
                        <td style="padding: 15px;">
                            x <?= $item['quantity'] ?>
                        </td>
                        
                        <td style="padding: 15px; font-weight: bold; color: #2c3e50;">
                            <?= number_format($item['subtotal'], 2, ',', ' ') ?> €
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="text-align: right; background: #f8f9fa; padding: 20px; border-radius: 8px;">
            <h2 style="margin: 0 0 20px 0;">Total à payer : <span style="color: #007bff;"><?= number_format($total, 2, ',', ' ') ?> €</span></h2>
            
            <div style="display: flex; justify-content: flex-end; gap: 15px;">
                <a href="/" style="padding: 12px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 5px;">
                    Continuer mes achats
                </a>
                <button onclick="alert('Fonctionnalité de paiement à venir !')" 
                        style="padding: 12px 25px; background: #28a745; color: white; border: none; font-size: 1.1em; border-radius: 5px; cursor: pointer;">
                    Valider la commande
                </button>
            </div>
            
            <div style="margin-top: 15px;">
                <a href="/cart/clear" style="color: #dc3545; text-decoration: underline; font-size: 0.9em;">Vider le panier</a>
            </div>
        </div>

    <?php endif; ?>
</div>