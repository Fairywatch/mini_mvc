<h1>Se connecter</h1>

<?php if (isset($error)): ?>
    <p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form action="<?= BASE_URL ?>/login" method="POST" style="max-width: 300px;">
    <div style="margin-bottom: 10px;">
        <label>Email :</label><br>
        <input type="email" name="email" required style="width: 100%;">
    </div>
    
    <div style="margin-bottom: 10px;">
        <label>Mot de passe :</label><br>
        <input type="password" name="password" required style="width: 100%;">
    </div>

    <button type="submit">Connexion</button>
</form>

<p>Pas encore de compte ? <a href="<?= BASE_URL ?>/register">S'inscrire ici</a></p>