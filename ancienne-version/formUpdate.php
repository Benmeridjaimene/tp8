<!DOCTYPE html>
<!-- ============================================================
     formUpdate.php : formulaire de mise à jour d'une personne (Exo 14)
     Les données sont envoyées en POST vers updatePerson.php.
     Noms et ids des champs imposés par l'énoncé :
       valId / form_id, valNom / form_nom,
       valPrenom / form_prenom, valPoints / form_points
     ============================================================ -->
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="carte carte-formulaire">
    <!-- Formulaire : action = updatePerson.php, method = POST -->
    <form class="formulaire" action="updatePerson.php" method="POST">
        <h1>Modifier une personne</h1>

        <!-- Identifiant de la personne à modifier -->
        <div class="champ">
            <label for="form_id">id:</label>
            <input type="number" name="valId" id="form_id" min="1" step="1" required>
        </div>

        <!-- Nouveau nom (VARCHAR(20)) -->
        <div class="champ">
            <label for="form_nom">Nom:</label>
            <input type="text" name="valNom" id="form_nom" maxlength="20" required>
        </div>

        <!-- Nouveau prénom (VARCHAR(20)) -->
        <div class="champ">
            <label for="form_prenom">Prénom:</label>
            <input type="text" name="valPrenom" id="form_prenom" maxlength="20" required>
        </div>

        <!-- Nouveaux points (FLOAT) -->
        <div class="champ">
            <label for="form_points">Points:</label>
            <input type="number" name="valPoints" id="form_points" step="any" required>
        </div>

        <div class="actions">
            <!-- Annuler : retour à la page principale sans rien modifier -->
            <a class="btn btn-annuler" href="index.html">Annuler</a>
            <!-- Envoi du formulaire -->
            <button class="btn btn-modifier" type="submit">Edit</button>
        </div>
    </form>
</div>

</body>
</html>