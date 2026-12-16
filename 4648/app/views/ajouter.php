<?php ob_start(); ?>

<h1>Ajouter un étudiant</h1>

<form method="post" action="/ajouter">
    <p>
        <label>Nom<br>
            <input name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
        </label>
    </p>
    <p>
        <label>Prénom<br>
            <input name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
        </label>
    </p>
    <p>
        <label>Email<br>
            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
        </label>
    </p>
    <p>
        <label>Promo<br>
            <input name="promo" value="<?= htmlspecialchars($_POST['promo'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
        </label>
    </p>
    <button type="submit">Enregistrer</button>
</form>

<p><a href="/">Retour à la liste</a></p>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>