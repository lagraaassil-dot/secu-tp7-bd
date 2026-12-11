<?php
// Exo 14 : Formulaire de mise à jour

session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD-Persons - Modifier</title>
</head>
<body>

    <div>

        <!-- Formulaire envoyé en POST vers updatePerson.php -->
        <form action="updatePerson.php" method="post">

            <p>
                <label for="form_id">id:</label>
                <input type="text" id="form_id" name="valId">
            </p>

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
                <button type="submit">Edit</button>
            </div>

        </form>

    </div>

</body>
</html>