<?php ob_start(); ?>
<h1>Liste des étudiants</h1>
<table>
<tr>
  <th>#</th>
  <th>Nom</th>
  <th>Prénom</th>
  <th>Promo</th>
  <th></th>
  <th></th>
</tr>
<?php foreach ($etudiants as $e): ?>
<tr>
  <td><?= $e['id'] ?></td>
  <td><?= htmlspecialchars($e['nom']) ?></td>
  <td><?= htmlspecialchars($e['prenom']) ?></td>
  <td><?= htmlspecialchars($e['promo']) ?></td>
  <td><a href="/etudiant/<?= $e['id'] ?>">Voir la fiche</a></td>
  <td><a href="/modifier/<?= $e['id'] ?>">Modifier</a></td>
</tr>
<?php endforeach; ?>
</table>

<a href="/ajouter">Ajouter</a>

<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
