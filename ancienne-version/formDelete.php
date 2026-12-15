<!DOCTYPE html>
<!-- ============================================================
     formDelete.php : formulaire de suppression d'une personne (Exo 15)
     Les données sont envoyées en POST vers deletePerson.php.
     Nom et id du champ imposés par l'énoncé : valId / form_id
     ============================================================ -->
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="carte carte-formulaire">
    <!-- Formulaire : action = deletePerson.php, method = POST -->
    <form class="formulaire" action="deletePerson.php" method="POST">
        <h1>Supprimer une personne</h1>

        <!-- Identifiant de la personne à supprimer -->
        <div class="champ">
            <label for="form_id">id:</label>
            <input type="number" name="valId" id="form_id" min="1" step="1" required>
        </div>

        <div class="actions">
            <!-- Annuler : retour à la page principale sans rien supprimer -->
            <a class="btn btn-annuler" href="index.html">Annuler</a>
            <!-- Envoi du formulaire -->
            <button class="btn btn-supprimer" type="submit">Supprimer</button>
        </div>
    </form>
</div>

</body>
</html>