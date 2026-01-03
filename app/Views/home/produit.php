<a href="<?= BASE_URL ?>/" style="text-decoration: none;">&larr; Retour aux produits</a>

<?php if (empty($product)): ?>
    <h1>Produit introuvable</h1>
    <p>Désolé, ce produit n'existe pas ou a été supprimé.</p>
<?php else: ?>
    <div class="product-detail" style="display: flex; gap: 40px; margin-top: 20px;">
        
        <div class="product-image">
            <img src="/assets/img/<?= htmlspecialchars($product['image']) ?>" 
                 alt="<?= htmlspecialchars($product['nom']) ?>" 
                 style="max-width: 400px; border: 1px solid #ddd; padding: 10px;">
        </div>

        <div class="product-info">
            <h1><?= htmlspecialchars($product['nom']) ?></h1>
            
            <h2 style="color: #2c3e50;"><?= htmlspecialchars($product['prix']) ?> €</h2>
            
            <p><strong>Stock :</strong> 
                <?php if ($product['stock'] > 0): ?>
                    <span style="color: green;">En stock (<?= $product['stock'] ?>)</span>
                <?php else: ?>
                    <span style="color: red;">Rupture de stock</span>
                <?php endif; ?>
            </p>

            <p style="margin: 20px 0; line-height: 1.6;">
                <?= nl2br(htmlspecialchars($product['description'])) ?>
            </p>

            <?php if ($product['stock'] > 0 && $product['disponible']): ?>
                <form action="<?= BASE_URL ?>/panier/add" method="POST">
                    <input type="hidden" name="id_produit" value="<?= $product['id_produit'] ?>">
                    <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; cursor: pointer; font-size: 16px;">
                        Ajouter au panier
                    </button>
                </form>
            <?php else: ?>
                <button disabled style="padding: 10px 20px; background-color: #ccc; border: none; font-size: 16px;">
                    Indisponible
                </button>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>