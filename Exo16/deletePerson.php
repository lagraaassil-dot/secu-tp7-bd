<?php
// Exo 16 : traitement de la suppression d'une personne de la table person

// Suppression seulement si l'id a été reçu en POST
if (array_key_exists('valId', $_POST)) {

    // Récupération de l'id de la ligne à supprimer, converti en entier
    $id = (int) $_POST['valId'];

    // Paramètres de connexion MySQL (voir slides 80-81)
    $host = "localhost";
    $user = "root";
    $password = "";
    $dbname = "db_persons";
    $port = 3306;

    // Chaîne DSN pour MySQL (voir slides 80-81)
    $dsn = "mysql:host=$host;dbname=$dbname;port=$port";

    // Connexion au SGBD : création d'une instance PDO (voir slide 82)
    $pdo = new PDO($dsn, $user, $password);

    // Requête DELETE paramétrée : seule la ligne qui a cet id est supprimée (voir slide 103)
    $sql = "DELETE FROM person WHERE id = :id";

    // Préparation puis exécution de la requête (voir slide 103)
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id' => $id
    ]);
}

// Redirection vers la page principale, puis arrêt du script (voir slide 103)
header('Location: index.php');
exit;
