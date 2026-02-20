<?php
require_once('connexion.php');

$id = $_POST['id'];
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$salaire = $_POST['salaire'];
$service = $_POST['service'];

$sql = "UPDATE salaries 
        SET nom = ?, prenom = ?, salaire = ?, service = ?
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$nom, $prenom, $salaire, $service, $id]);

header('Location: adminSalaries.php');
exit;