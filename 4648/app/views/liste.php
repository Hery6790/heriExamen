<?php ob_start(); ?>

<h1>Liste</h1>
<table>
<tr>
  <th>id</th>
  <th>Hectars Travailles</th>
  <th>Date Debut</th>
  <th>Date Fin</th>
  <th>Recette</th>
  <th>Gasoil</th>
  <th>Benefice</th>
</tr>
<?php foreach ($interventions as $i): ?>
<tr>
  <td><?= (int) $i['idIntervention'] ?></td>
  <td><?= htmlspecialchars((string) $i['hectaresTravailles']) ?></td>
  <td><?= htmlspecialchars((string) $i['dateDebut']) ?></td>
  <td><?= htmlspecialchars((string) $i['dateFin']) ?></td>
  <td><?= htmlspecialchars((string) $i['montantRecette']) ?></td>
  <td><?= htmlspecialchars((string) $i['montantGasoil']) ?></td>
  <td><?= htmlspecialchars((string) $i['benefice']) ?></td>
</td>
</tr>
  <?php endforeach; ?>
</table>
<a href="pannes.php">Liste des pannes</a>
<?php $content = ob_get_clean(); 
include __DIR__ . '/layout.php'; ?>
