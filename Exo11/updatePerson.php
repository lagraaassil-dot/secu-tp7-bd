<?php
// Exo 14 : Mise à jour 
session_start();

// Vérifier que tous les champs ont été reçus en POST
if (array_key_exists('valNom', $_POST) &&
    array_key_exists('valPrenom', $_POST) &&
    array_key_exists('valPoints', $_POST) &&
    array_key_exists('valId', $_POST)) {

    // Récupération des données du formulaire
    $nom = $_POST['valNom'];
    $prenom = $_POST['valPrenom'];
    $points = (int) $_POST['valPoints'];
    $id = (int) $_POST['valId'];

    // Paramètres de connexion MySQL (voir slide 81)
    $host = "localhost";
    $user = "root";
    $password = "";
    $dbname = "db_persons";
    $port = 3306;

    $dsn = "mysql:host=$host;dbname=$dbname;port=$port";

    // Connexion au SGBD avec PDO (voir slide 82)
    $pdo = new PDO($dsn, $user, $password);

    // Requête UPDATE sur la ligne ciblée par son id (voir slide 99)
    $sql = "UPDATE person SET nom = :nom, prenom = :prenom, points = :points WHERE id = :id";

    // Préparation puis exécution (voir slide 99)
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':points' => $points,
        ':id' => $id
    ]);
}

// Redirection vers persons.php
header('Location: persons.php');
exit();
?>