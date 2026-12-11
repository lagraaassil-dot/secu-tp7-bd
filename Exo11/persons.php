<?php
// Exo 12 : Sélection 

// Paramètres de configuration du connecteur PDO (voir slides 80-81)
$host = "localhost";
$user = "root";
$password = "";
$dbname ="db_persons";
$port = 3306;

// Chaîne DSN pour MySQL (voir slide 81)
$dsn ="mysql:host=$host;dbname=$dbname;port=$port";

// Connexion au SGBD : création d'une instance PDO (voir slide 82)
$pdo = new PDO($dsn, $user, $password);

// Construction et exécution de la requête SELECT (voir slides 83-84)
$stmt = $pdo->query("SELECT * FROM person");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD-Persons</title>
</head>
<body>


 <h1>Result:</h1>
<table border="1">

     <?php
            // Parcours des lignes (tableau associatif) et affichage en tableau HTML (voir slides 84-85)
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['nom'] . "</td>";
                echo "<td>" . $row['prenom'] . "</td>";
                echo "<td>" . $row['points'] . "</td>";
                echo "</tr>";

            }

            ?>


</table>


</body>
</html>