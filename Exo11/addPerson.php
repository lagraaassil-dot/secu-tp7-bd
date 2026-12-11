<?php
// Exo 13 : Insertion 

session_start();

// Vérifier que les champs du formulaire ont bien été reçus en POST
if (array_key_exists('valNom', $_POST) &&
    array_key_exists('valPrenom', $_POST) &&
    array_key_exists('valPoints', $_POST)) {

    // Récupération des données saisies 
    $nom = $_POST['valNom'];
    $prenom = $_POST['valPrenom'];
    $points = (int) $_POST['valPoints'];

    // Paramètres de connexion MySQL (voir slide 81)
    $host = "localhost";
    $user = "root";
    $password = "";
    $dbname = "db_persons";
    $port = 3306;

    $dsn = "mysql:host=$host;dbname=$dbname;port=$port";

    // Connexion au SGBD avec PDO (voir slide 82)
    $pdo = new PDO($dsn, $user, $password);

    // Requête INSERT (voir slide 92)
    $sql = "INSERT INTO person (nom, prenom, points)
            VALUES (:nom, :prenom, :points)";

    // Préparation puis exécution de la requête (voir slides 92-94)
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':points' => $points
    ]);
}

// Redirection vers persons.php 
header('Location: persons.php');

exit();
?>