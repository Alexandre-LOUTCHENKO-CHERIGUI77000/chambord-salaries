<?php
require_once("connexion.php");

function getLesSalaries() {
    try {
        global $conn;
        $sql = "SELECT * FROM salaries";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

function getNbSalaries() {
    try {
        global $conn;
        $sql = "SELECT COUNT(*) AS nb FROM salaries";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultat['nb'];
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

function getSalaireMoyen() {
    try {
        global $conn;
        $sql = "SELECT ROUND(AVG(salaire), 2) AS moyenne FROM salaries";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['moyenne'];
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

function getSalaireMin() {
    global $conn;
    return $conn->query("SELECT MIN(salaire) FROM salaries")->fetchColumn();
}

function getSalaireMax() {
    global $conn;
    return $conn->query("SELECT MAX(salaire) FROM salaries")->fetchColumn();
}

function getNbSalariesParService() {
    try {
        global $conn;
        $sql = "SELECT service, COUNT(*) AS nb FROM salaries GROUP BY service";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

function ajouterSalarie($nom, $prenom, $date_naissance, $date_embauche, $salaire, $service) {
    try {
        global $conn;

        $sql = "INSERT INTO salaries 
                (nom, prenom, date_naissance, date_embauche, salaire, service)
                VALUES (:nom, :prenom, :date_naissance, :date_embauche, :salaire, :service)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':date_naissance' => $date_naissance,
            ':date_embauche' => $date_embauche,
            ':salaire' => $salaire,
            ':service' => $service
        ]);

    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

function getSalarieById($id) {
    global $conn;
    $sql = "SELECT * FROM salaries WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
