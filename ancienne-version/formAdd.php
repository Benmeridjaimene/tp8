<!DOCTYPE html>
<!-- ============================================================
     formAdd.php : formulaire d'insertion d'une personne (Exo 13)
     Les données sont envoyées en POST vers addPerson.php.
     Noms et ids des champs imposés par l'énoncé :
       valNom / form_nom, valPrenom / form_prenom,
       valPoints / form_points
     ============================================================ -->
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="carte carte-formulaire">
    <!-- Formulaire : action = addPerson.php, method = POST -->
    <form class="formulaire" action="addPerson.php" method="POST">
        <h1>Ajouter une personne</h1>

        <!-- Champ Nom (la colonne nom est un VARCHAR(20)) -->
        <div class="champ">
            <label for="form_nom">Nom:</label>
            <input type="text" name="valNom" id="form_nom" maxlength="20" required>
        </div>

        <!-- Champ Prénom (VARCHAR(20)) -->
        <div class="champ">
            <label for="form_prenom">Prénom:</label>
            <input type="text" name="valPrenom" id="form_prenom" maxlength="20" required>
        </div>

        <!-- Champ Points (FLOAT) -->
        <div class="champ">
            <label for="form_points">Points:</label>
            <input type="number" name="valPoints" id="form_points" step="any" required>
        </div>

        <div class="actions">
            <!-- Annuler : retour à la page principale sans rien enregistrer -->
            <a class="btn btn-annuler" href="index.html">Annuler</a>
            <!-- Envoi du formulaire -->
            <button class="btn btn-ajouter" type="submit">Insérer</button>
        </div>
    </form>
</div>

</body>
</html>