<?php
// Exo 16 : traitement de la modification d'une personne de la table person

// Mise à jour seulement si les quatre champs du formulaire ont été reçus en POST
if (array_key_exists('valId', $_POST) &&
    array_key_exists('valNom', $_POST) &&
    array_key_exists('valPrenom', $_POST) &&
    array_key_exists('valPoints', $_POST)) {

    // Récupération des valeurs saisies ; l'id est converti en entier et les points en nombre décimal (colonne FLOAT)
    $id = (int) $_POST['valId'];
    $nom = $_POST['valNom'];
    $prenom = $_POST['valPrenom'];
    $points = (float) $_POST['valPoints'];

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

    // Requête UPDATE paramétrée : seule la ligne qui a cet id est modifiée (voir slide 99)
    $sql = "UPDATE person SET nom = :nom, prenom = :prenom, points = :points WHERE id = :id";

    // Préparation puis exécution de la requête avec les valeurs saisies (voir slide 99)
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id' => $id,
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':points' => $points
    ]);
}

// Redirection vers la page principale, puis arrêt du script (voir slide 99)
header('Location: index.php');
exit;