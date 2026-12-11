<?php
// Exo 14 : Formulaire de Suppression

session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD-Persons - Supprimer</title>
</head>
<body>

    <div>

        <!-- Formulaire envoyé en POST vers deletePerson.php -->
        <form action="deletePerson.php" method="post">

            <p>
                <label for="form_id">id:</label>
                <input type="text" id="form_id" name="valId">
            </p>

            <div>
                <button type="submit">Supprimer</button>
            </div>

        </form>

    </div>

</body>
</html>