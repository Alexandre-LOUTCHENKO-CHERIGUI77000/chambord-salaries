<?php
require_once('header.html');
require_once('fonctions.php');

$lesSalaries = getLesSalaries();
?>

<div class="container my-5">
  <h2>Administration des salariés</h2>

  <a href="ajoutSalarie.php" class="btn btn-success mb-3">
    + Ajouter un salarié
  </a>

  <table class="table table-bordered table-hover">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Salaire</th>
        <th>Service</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($lesSalaries as $s): ?>
      <tr>
        <td><?= htmlspecialchars($s['id']) ?></td>
        <td><?= htmlspecialchars($s['nom']) ?></td>
        <td><?= htmlspecialchars($s['prenom']) ?></td>
        <td><?= htmlspecialchars($s['salaire']) ?> €</td>
        <td><?= htmlspecialchars($s['service']) ?></td>
        <td>
          <a href="updateSalarie.php?id=<?= $s['id'] ?>" class="btn btn-primary btn-sm">
            Modifier
          </a>
          <a href="deleteSalaries.php?id=<?= $s['id'] ?>" 
             class="btn btn-danger btn-sm"
             onclick="return confirm('Supprimer ce salarié ?')">
            Supprimer
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require_once('footer.html'); ?>