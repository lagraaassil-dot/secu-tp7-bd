<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD-Persons - Supprimer</title>
</head>
<body style="background-color: #f2f2f2; font-family: Calibri, Arial, sans-serif; font-size: 14px; color: #333;">

    <!-- Conteneur du formulaire -->
    <div style="width: 350px; margin: 40px auto; padding: 20px; background-color: #fff; border: 1px solid #ddd; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);">

        <!-- Formulaire de suppression : envoyé en POST vers deletePerson.php -->
        <form action="deletePerson.php" method="post">

            <!-- Champ de saisie : l'attribut name sert de clé dans $_POST ; l'id désigne la ligne à supprimer -->
            <p style="margin: 0 0 20px 0;">
                <label for="form_id" style="display: inline-block; width: 70px; font-weight: bold;">ID:</label>
                <input type="number" id="form_id" name="valId" min="1" required style="padding: 5px; width: 220px;">
            </p>

            <!-- Bouton Supprimer : envoie le formulaire vers deletePerson.php -->
            <!-- Bouton Annuler : lien de retour vers la page principale sans rien supprimer -->
            <div style="display: flex; justify-content: center; gap: 10px;">
                <button type="submit" style="background-color: #007bbd; color: white; border: none; padding: 8px 20px; cursor: pointer; font-weight: bold;">Supprimer</button>
                <a href="index.php" style="background-color: #007bbd; color: white; padding: 8px 20px; text-decoration: none; font-weight: bold; font-size: 13.33px;">Annuler</a>
            </div>

        </form>

    </div>

</body>
</html>
