<?php
// Exo 16 : page Console Tableau, affiche en JSON les données de la table person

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

// Construction de la requête SELECT : toutes les personnes, triées par id (voir slide 83)
$stmt = $pdo->query("SELECT * FROM person ORDER BY id");

// Exécution de la requête et récupération des lignes sous forme de tableaux associatifs (voir slide 84)
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Construction du tableau des personnes : seuls nom, prenom et points sont conservés (sans l'id)
$persons = array();
foreach ($rows as $row) {
    $persons[] = array(
        "nom" => $row['nom'],
        "prenom" => $row['prenom'],
        "points" =>$row['points']
    );
}

// Nombre de lignes
$lignes = count($persons);

// Total des points
$points = 0;
foreach ($persons as $person) {
    $points += $person['points'];
}

// Tableau associatif regroupant les 3 variables $persons, $lignes et $points
$data = array(
    "data" => $persons,
    "lignes" => $lignes,
    "points" => $points
);

// Encodage du tableau en JSON
$json = json_encode($data);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD-Persons - Console Tableau</title>
</head>
<body style="background-color: #f2f2f2; font-family: Calibri, Arial, sans-serif; font-size: 14px; color: #333;">

    <!-- Conteneur du JSON -->
    <div style="width: 60%; margin: 40px auto; padding: 20px; background-color: #fff; border: 1px solid #ddd; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);">

        <!-- Affichage du JSON -->
        <p style="margin: 0 0 20px 0; word-wrap: break-word;"><?php echo $json; ?></p>

        <!-- Bouton Retour : lien vers la page principale -->
        <div style="display: flex; justify-content: flex-end;">
            <a href="index.php" style="background-color: #007bbd; color: white; padding: 8px 20px; text-decoration: none; font-weight: bold; font-size: 13.33px;">Retour</a>
        </div>

    </div>

</body>
</html>