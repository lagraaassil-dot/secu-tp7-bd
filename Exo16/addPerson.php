<?php
// Exo 16 : traitement de l'ajout d'une personne dans la table person

// Insertion seulement si les trois champs du formulaire ont été reçus en POST
if (array_key_exists('valNom', $_POST) &&
    array_key_exists('valPrenom', $_POST) &&
    array_key_exists('valPoints', $_POST)) {

    // Récupération des valeurs saisies ; les points sont convertis en nombre décimal (colonne FLOAT)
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

    // Requête INSERT paramétrée : les valeurs sont transmises séparément de la requête (voir slide 92)
    $sql = "INSERT INTO person (nom, prenom, points)
            VALUES (:nom, :prenom, :points)";

    // Préparation puis exécution de la requête avec les valeurs saisies (voir slide 92)
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':points' => $points
    ]);
}

// Redirection vers la page principale, puis arrêt du script (voir slide 93)
header('Location: index.php');
exit;