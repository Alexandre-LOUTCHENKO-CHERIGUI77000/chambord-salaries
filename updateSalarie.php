<?php
require_once('header.html');
require_once('fonctions.php');

$id = $_GET['id'];
$salarie = getSalarieById($id);
?>

<div class="container my-5">
  <h2>Modifier un salarié</h2>

  <form action="traitementUpdateSalarie.php" method="post">
    <input type="hidden" name="id" value="<?= $salarie['id'] ?>">

    <div class="mb-3">
      <label>Nom</label>
      <input type="text" name="nom" class="form-control" value="<?= $salarie['nom'] ?>" required>
    </div>

    <div class="mb-3">
      <label>Prénom</label>
      <input type="text" name="prenom" class="form-control" value="<?= $salarie['prenom'] ?>" required>
    </div>

    <div class="mb-3">
      <label>Salaire</label>
      <input type="number" name="salaire" class="form-control" value="<?= $salarie['salaire'] ?>" required>
    </div>

    <div class="mb-3">
      <label>Service</label>
      <input type="text" name="service" class="form-control" value="<?= $salarie['service'] ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="adminSalaries.php" class="btn btn-secondary">Annuler</a>
  </form>
</div>

<?php require_once('footer.html'); ?>