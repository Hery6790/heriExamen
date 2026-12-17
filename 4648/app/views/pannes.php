<?php ob_start(); ?>

<h1>Liste des pannes</h1>
<table>
<tr>
  <th>id</th>
  <th>Date Debut</th>
  <th>Date Fin</th>
  <th>Motif</th>
  <th>Tracteur</th>
</tr>
<?php foreach ($pannes as $p): ?>
<tr>
  <td><?php echo htmlspecialchars($p['idPanne']); ?></td>
  <td><?php echo htmlspecialchars($p['dateDebut']); ?></td>
  <td><?php echo htmlspecialchars($p['dateFin']); ?></td>
  <td><?php echo htmlspecialchars($p['numeroTracteur']); ?></td>
</tr>
<?php endforeach; ?>
</table>