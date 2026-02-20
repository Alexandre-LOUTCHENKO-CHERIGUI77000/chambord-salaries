<?php
require_once('header.html');
require_once('fonctions.php');

// Données principales
$lesSalaries = getLesSalaries();

// Statistiques
$nbSalaries   = getNbSalaries();
$salaireMoyen = getSalaireMoyen();
$salaireMin   = getSalaireMin();
$salaireMax   = getSalaireMax();
$nbParService = getNbSalariesParService();
?>

<div class="container my-5">

  <!-- STATISTIQUES -->
  <h2 class="mb-3">Statistiques</h2>

  <ul class="list-group mb-4">
    <li class="list-group-item">
      Nombre de salariés : <strong><?= $nbSalaries ?></strong>
    </li>
    <li class="list-group-item">
      Salaire moyen : <strong><?= $salaireMoyen ?> €</strong>
    </li>
    <li class="list-group-item">
      Salaire minimum : <strong><?= $salaireMin ?> €</strong>
    </li>
    <li class="list-group-item">
      Salaire maximum : <strong><?= $salaireMax ?> €</strong>
    </li>
  </ul>

  <!-- SALARIÉS PAR SERVICE -->
  <h3>Salariés par service</h3>

  <table class="table table-bordered w-50 mb-5">
    <thead>
      <tr>
        <th>Service</th>
        <th>Nombre</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($nbParService as $service): ?>
        <tr>
          <td><?= htmlspecialchars($service['service']) ?></td>
          <td><?= $service['nb'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- LISTE DES SALARIÉS -->
  <h1 class="mb-4">Liste des salariés</h1>

  <table class="table table-hover">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Date de naissance</th>
        <th>Date d'embauche</th>
        <th>Salaire</th>
        <th>Service</th>
      </tr>
    </thead>

    <tbody>
      <?php foreach ($lesSalaries as $leSalarie): ?>
        <tr>
          <td><?= htmlspecialchars($leSalarie['id']) ?></td>
          <td><?= htmlspecialchars($leSalarie['nom']) ?></td>
          <td><?= htmlspecialchars($leSalarie['prenom']) ?></td>
          <td><?= htmlspecialchars($leSalarie['date_naissance']) ?></td>
          <td><?= htmlspecialchars($leSalarie['date_embauche']) ?></td>
          <td><?= htmlspecialchars($leSalarie['salaire']) ?></td>
          <td><?= htmlspecialchars($leSalarie['service']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

</div>

<?php
require_once('footer.html');
?>

