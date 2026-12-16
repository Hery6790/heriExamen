<?php ob_start(); ?>
<h1>Liste des tracteurs</h1>
<table>
<tr>
  <th>#</th>
  <th>Numero</th>
</tr>
<?php foreach ($tracteur as $e): ?>
<tr>
  <td><?= $e['idTracteur'] ?></td>
  <td><?= htmlspecialchars($e['numero']) ?></td>
  <td><a href="/tracteur/<?= $e['id'] ?>">Voir la fiche</a></td>
  <td><a href="/modifier/<?= $e['id'] ?>">Modifier</a></td>
</tr>
<?php endforeach; ?>
</table>

<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
