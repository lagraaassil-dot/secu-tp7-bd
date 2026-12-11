<?php
// Exo 13 : Formulaire d'insertion 

session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD-Persons - Ajouter</title>
</head>
<body>


    <div>

        <!-- Formulaire envoyé en POST vers addPerson.php-->
        <form action="addPerson.php" method="post">

            <p>
                <label for="form_nom">Nom:</label>
                <input type="text" id="form_nom" name="valNom">
            </p>

            <p>
                <label for="form_prenom">Prénom:</label>
                <input type="text" id="form_prenom" name="valPrenom">
            </p>

            <p>
                <label for="form_points">Points:</label>
                <input type="number" id="form_points" name="valPoints">
            </p>

            <div>
                <button type="submit">Insérer</button>
            </div>

        </form>

    </div>

</body>
</html>