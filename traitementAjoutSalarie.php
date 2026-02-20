<?php
require_once('fonctions.php');

if (
    isset(
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['date_naissance'],
        $_POST['date_embauche'],
        $_POST['salaire'],
        $_POST['service']
    )
) {
    ajouterSalarie(
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['date_naissance'],
        $_POST['date_embauche'],
        $_POST['salaire'],
        $_POST['service']
    );
}

// REDIRECTION (PRG)
header('Location: listeSalaries.php');
exit;
