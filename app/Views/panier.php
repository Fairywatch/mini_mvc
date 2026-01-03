<h1>🛒 Mon Panier</h1>

<p><a href="<?= BASE_URL ?>/" style="text-decoration: none;">&larr; Continuer mes achats</a></p>

<?php if (empty($cartItems)): ?>
    <div style="text-align: center; padding: 50px; background: #f9f9f9; border-radius: 8px;">
        <p>Votre panier est vide.</p>
        <a href="<?= BASE_URL ?>/" class="btn">Voir les produits</a>
    </div>
<?php else: ?>
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead style="background-color: #f4f4f4; text-align: left;">
            <tr>
                <th style="padding: 10px; border-bottom: 2px solid #ddd;">Produit</th>
                <th style="padding: 10px; border-bottom: 2px solid #ddd;">Prix</th>
                <th style="padding: 10px; border-bottom: 2px solid #ddd;">Qté</th>
                <th style="padding: 10px; border-bottom: 2px solid #ddd;">Total</th>
                <th style="padding: 10px; border-bottom: 2px solid #ddd;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cartItems as $item): ?>
                <tr>
                    <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                        <?= htmlspecialchars($item['product']['nom']) ?>
                    </td>
                    <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                        <?= number_format((float)$item['product']['prix'], 2, ',', ' ') ?> €
                    </td>
                    <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                        <?= $item['qty'] ?>
                    </td>
                    <td style="padding: 10px; border-bottom: 1px solid #ddd; font-weight: bold;">
                        <?= number_format($item['subtotal'], 2, ',', ' ') ?> €
                    </td>
                    <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                        <a href="<?= BASE_URL ?>/panier/remove?id=<?= $item['product']['id_produit'] ?>" 
                           style="color: red; text-decoration: none;"
                           onclick="return confirm('Supprimer cet article ?');">
                           ❌
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot style="background-color: #f9f9f9;">
            <tr>
                <td colspan="3" style="padding: 15px; text-align: right;"><strong>Total :</strong></td>
                <td colspan="2" style="padding: 15px; font-size: 1.2em; color: green; font-weight: bold;">
                    <?= number_format($total, 2, ',', ' ') ?> €
                </td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 20px; display: flex; justify-content: space-between;">
        <a href="<?= BASE_URL ?>/panier/clear" 
           style="background-color: #e74c3c; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;"
           onclick="return confirm('Vider tout le panier ?');">
           Vider le panier
        </a>

        <a href="<?= BASE_URL ?>/order" 
           style="background-color: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
           Valider la commande &rarr;
        </a>
    </div>
<?php endif; ?>