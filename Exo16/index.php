<?php
// Exo 16 : page principale de la mini-application CRUD-Persons (lecture depuis MySQL)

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
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Nombre de lignes du tableau
$lignes = count($persons);

// Total des points : somme de la colonne points de chaque ligne
$points = 0;
foreach ($persons as $person) {
    $points += $person['points'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD-Persons</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Conteneur principal de la page -->
    <div id="table_container">

        <!-- Tableau : les lignes sont générées par PHP à partir des données de la base (voir slide 85) -->
        <table>
            <tr>
                <th class="col_number">N°</th>
                <th class="col_text">Nom</th>
                <th class="col_text">Prénom</th>
                <th class="col_number">Points</th>
            </tr>

            <?php
            // Une ligne HTML par personne récupérée dans la base (voir slides 84-85)
            foreach ($persons as $person) {
                echo "<tr class='row'>";
                echo "<td class='col_number'>" . $person['id'] . "</td>";
                echo "<td class='col_text'>" .$person['nom']. "</td>";
                echo "<td class='col_text'>" .$person['prenom']. "</td>";
                echo "<td class='col_number'>" . $person['points'] . "</td>";
                echo "</tr>";
            }
            ?>

        </table>

        <!-- Résumé : nombre de lignes et total des points -->
        <div id="container_summary">
            <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?php echo $points; ?></p>
        </div>

        <!-- Boutons de navigation : chacun est un formulaire qui ouvre la page correspondante -->
        <div id="container_btn">

            <!-- Vers dataJson.php : affichage des données au format JSON -->
            <form action="dataJson.php" method="post">
                <button type="submit" class="btn-consol">Console Tableau</button>
            </form>

            <!-- Vers formDelete.php : formulaire de suppression -->
            <form action="formDelete.php" method="post">
                <button type="submit" class="btn-del">Supprimer</button>
            </form>

            <!-- Vers formUpdate.php : formulaire de modification -->
            <form action="formUpdate.php" method="post">
                <button type="submit" class="btn-update">Modifier</button>
            </form>

            <!-- Vers formAdd.php : formulaire d'ajout -->
            <form action="formAdd.php" method="post">
                <button type="submit" class="btn-add">Ajouter</button>
            </form>

        </div>

    </div>

</body>
</html>
