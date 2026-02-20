<?php
require_once('header.html');
?>

<div class="container my-5">
  <h1>Ajouter un salarié</h1>

  <form method="post" action="traitementAjoutSalarie.php">

    <div class="mb-3">
      <label class="form-label">Nom</label>
      <input type="text" name="nom" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Prénom</label>
      <input type="text" name="prenom" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Date de naissance</label>
      <input type="date" name="date_naissance" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Date d'embauche</label>
      <input type="date" name="date_embauche" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Salaire</label>
      <input type="number" step="0.01" name="salaire" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Service</label>
      <input type="text" name="service" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Ajouter</button>
    <a href="listeSalaries.php" class="btn btn-secondary">Annuler</a>
  </form>
</div>

<?php
require_once('footer.html');
?>
