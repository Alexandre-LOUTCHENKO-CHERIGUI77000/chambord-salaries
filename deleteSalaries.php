<?php
require_once('connexion.php');

$id = $_GET['id'];

$sql = "DELETE FROM salaries WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

header('Location: adminSalaries.php');
exit;