<h1>Nos Produits</h1>

<div class="product-list" style="display: flex; flex-wrap: wrap; gap: 20px;">
    <?php foreach ($products as $p): ?>
        <div class="card" style="border: 1px solid #ccc; padding: 10px; width: 200px;">
            <img src="/assets/img/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>" style="width:100%">
            
            <h3><?= htmlspecialchars($p['nom']) ?></h3>
            <p><?= htmlspecialchars($p['prix']) ?> €</p>
            
            <a href="product?id=<?= $p['id_produit'] ?>">Voir le détail</a>
            
            <form action="<?= BASE_URL ?>/panier/add" method="POST">
                <input type="hidden" name="id_produit" value="<?= $p['id_produit'] ?>">
                <button type="submit">Ajouter au panier</button>
            </form>
        </div>
    <?php endforeach; ?>
</div>

