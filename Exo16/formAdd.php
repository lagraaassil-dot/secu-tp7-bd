<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD-Persons - Ajouter</title>
</head>
<body style="background-color: #f2f2f2; font-family: Calibri, Arial, sans-serif; font-size: 14px; color: #333;">

    <!-- Conteneur du formulaire -->
    <div style="width: 350px; margin: 40px auto; padding: 20px; background-color: #fff; border: 1px solid #ddd; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);">

        <!-- Formulaire d'insertion : envoyé en POST vers addPerson.php-->
        <form action="addPerson.php" method="post">

            <!-- Champs de saisie : l'attribut name sert de clé dans $_POST -->
            <p style="margin: 0 0 10px 0;">
                <label for="form_nom" style="display: inline-block; width: 70px; font-weight: bold;">Nom:</label>
                <input type="text" id="form_nom" name="valNom" required style="padding: 5px; width: 220px;">
            </p>

            <p style="margin: 0 0 10px 0;">
                <label for="form_prenom" style="display: inline-block; width: 70px; font-weight: bold;">Prénom:</label>
                <input type="text" id="form_prenom" name="valPrenom" required style="padding: 5px; width: 220px;">
            </p>

            <p style="margin: 0 0 20px 0;">
                <label for="form_points" style="display: inline-block; width: 70px; font-weight: bold;">Points:</label>
                <input type="number" step="any" id="form_points" name="valPoints" required style="padding: 5px; width: 220px;">
            </p>

            <!-- Bouton Ajouter : envoie le formulaire vers addPerson.php -->
            <!-- Bouton Annuler : lien de retour vers la page principale sans rien enregistrer -->
            <div style="display: flex; justify-content: center; gap: 10px;">
                <button type="submit" style="background-color: #007bbd; color: white; border: none; padding: 8px 20px; cursor: pointer; font-weight: bold;">Ajouter</button>
                <a href="index.php" style="background-color: #007bbd; color: white; padding: 8px 20px; text-decoration: none; font-weight: bold; font-size: 13.33px;">Annuler</a>
            </div>

        </form>

    </div>

</body>
</html>