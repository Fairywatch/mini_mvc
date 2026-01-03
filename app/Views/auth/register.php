<h1>Créer un compte</h1>

<?php if (isset($error)): ?>
    <p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form action="<?= BASE_URL ?>/register" method="POST" style="max-width: 400px;">
    <div style="margin-bottom: 10px;">
        <label>Nom :</label><br>
        <input type="text" name="nom" required style="width: 100%;">
    </div>

    <div style="margin-bottom: 10px;">
        <label>Prénom :</label><br>
        <input type="text" name="prenom" required style="width: 100%;">
    </div>

    <div style="margin-bottom: 10px;">
        <label>Email :</label><br>
        <input type="email" name="email" required style="width: 100%;">
    </div>

    <div style="margin-bottom: 10px;">
        <label>Adresse :</label><br>
        <textarea name="adresse" required style="width: 100%;"></textarea>
    </div>

    <div style="margin-bottom: 10px;">
        <label>Mot de passe :</label><br>
        <input type="password" name="password" required style="width: 100%;">
    </div>

    <button type="submit">S'inscrire</button>
</form>