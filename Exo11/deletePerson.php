<?php
// Exo 15 : Suppression

session_start();

// Vérifier que l'id a bien été reçu en POST 
if (array_key_exists('valId', $_POST)) {

    // Récupération de l'id à supprimer 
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

    // Requête DELETE sur la ligne ciblée par son id (voir slide 103)
    $sql = "DELETE FROM person WHERE id = :id";

    // Préparation puis exécution (voir slide 103)
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id' => $id
    ]);
}

// Redirection vers persons.php
header('Location: persons.php');
exit();
?>