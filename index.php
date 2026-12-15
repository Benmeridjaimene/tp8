<?php

// Paramètres du serveur SGBD imposés par l'énoncé
$host     = "localhost";
$port     = 3306;
$user     = "root";
$password = "";            // mot de passe vide
$dbname   = "db_persons";  // base créée à l'exercice 4

// Fait lever une exception en cas d'erreur MySQL (gérée plus bas)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/* ------------------------------------------------------------
   PARTIE 1 : lecture JSON (remplace lire.php et dataJson.php)
   ------------------------------------------------------------ */
if (isset($_GET["lire"]) || isset($_GET["json"])) {
    // Définir le type de contenu JSON
    header("Content-Type: application/json; charset=UTF-8");
    try {
        // Connexion à MySQL
        $conn = new mysqli($host, $user, $password, $dbname, $port);
        $conn->set_charset("utf8mb4");

        // Récupérer toutes les personnes
        $resultat = $conn->query("SELECT id, nom, prenom, points FROM person ORDER BY id");
        $persons = [];
        while ($ligne = $resultat->fetch_assoc()) {
            $persons[] = $ligne;
        }
        $conn->close();

        // ?json=1 : affichage lisible (dataJson.php), ?lire=1 : JSON normal (lire.php)
        $options = JSON_UNESCAPED_UNICODE;
        if (isset($_GET["json"])) {
            $options |= JSON_PRETTY_PRINT;
        }
        echo json_encode($persons, $options);
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        echo json_encode(["erreur" => "Erreur MySQL : " . $e->getMessage()]);
    }
    exit;
}

/* ------------------------------------------------------------
   PARTIE 2 : ajout / modification / suppression (POST)
   (remplace addPerson.php, updatePerson.php, deletePerson.php)
   ------------------------------------------------------------ */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    header("Content-Type: application/json; charset=UTF-8");

    // Récupération des données du formulaire
    // (names : action, valId, valNom, valPrenom, valPoints)
    $action    = trim($_POST["action"]    ?? "");
    $valId     = trim($_POST["valId"]     ?? "");
    $valNom    = trim($_POST["valNom"]    ?? "");
    $valPrenom = trim($_POST["valPrenom"] ?? "");
    $valPoints = trim($_POST["valPoints"] ?? "");

    // Vérification des données avant d'agir sur la base
    $erreur = "";
    if ($action === "ajouter" || $action === "modifier") {
        if ($valNom === "" || $valPrenom === "" || !is_numeric($valPoints)
            || mb_strlen($valNom) > 20 || mb_strlen($valPrenom) > 20) {
            $erreur = "Données invalides : nom et prénom (20 caractères max) "
                    . "et un nombre pour les points sont obligatoires.";
        }
    }
    if (($action === "modifier" || $action === "supprimer") && !ctype_digit($valId)) {
        $erreur = "Id invalide : entrez un nombre entier.";
    }
    if (!in_array($action, ["ajouter", "modifier", "supprimer"])) {
        $erreur = "Action inconnue.";
    }
    if ($erreur !== "") {
        http_response_code(400);
        echo json_encode(["erreur" => $erreur]);
        exit;
    }

    try {
        // Connexion à MySQL
        $conn = new mysqli($host, $user, $password, $dbname, $port);
        $conn->set_charset("utf8mb4");

        if ($action === "ajouter") {
            // La colonne id n'est pas auto-incrémentée dans la table de l'énoncé,
            // donc le nouvel id = (plus grand id existant) + 1.
            $stmt = $conn->prepare(
                "INSERT INTO person (id, nom, prenom, points)
                 SELECT COALESCE(MAX(id), 0) + 1, ?, ?, ? FROM person"
            );
            // "ssd" : string, string, double
            $points = (float) $valPoints;
            $stmt->bind_param("ssd", $valNom, $valPrenom, $points);

        } elseif ($action === "modifier") {
            // Requête préparée : modifie la ligne qui a l'id demandé
            $stmt = $conn->prepare(
                "UPDATE person SET nom = ?, prenom = ?, points = ? WHERE id = ?"
            );
            // "ssdi" : string, string, double, integer
            $points = (float) $valPoints;
            $id     = (int) $valId;
            $stmt->bind_param("ssdi", $valNom, $valPrenom, $points, $id);

        } else { // supprimer
            // Requête préparée : supprime la ligne qui a cet id
            $stmt = $conn->prepare("DELETE FROM person WHERE id = ?");
            $id = (int) $valId;
            $stmt->bind_param("i", $id);
        }

        $stmt->execute();
        $stmt->close();
        $conn->close();

        // Réponse JSON (pas de redirection, la page ne se recharge pas)
        echo json_encode(["succes" => true]);

    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        echo json_encode(["erreur" => "Erreur MySQL : " . $e->getMessage()]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Panneau du formulaire (caché tant qu'on n'a pas cliqué sur un bouton) */
        #panneau { display: none; width: 585px; margin: 10px auto; padding: 10px;
                   border: 1px solid #dddddd; font-size: 12px; }
        #panneau h2 { margin: 0 0 8px; font-size: 14px; }
        #panneau .champ { margin-bottom: 6px; }
        #panneau label { display: inline-block; width: 60px; }
        #message { width: 585px; margin: 5px auto; color: red; font-size: 11px; }
        .actions button { color: white; border: none; padding: 5px 7px;
                          font-size: 10px; font-weight: bold; cursor: pointer; }
        .actions a.console { cursor: pointer; }
    </style>
</head>

<body>

    <!-- Tableau des personnes -->
    <table>

        <!-- En-tête du tableau -->
        <thead>
            <tr>
                <th>N°</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Points</th>
            </tr>
        </thead>

        <!-- Corps du tableau -->
        <tbody id="tablePersons">
        </tbody>

        <!-- Pied du tableau -->
        <tfoot>
            <tr class="information">
                <td colspan="2" id="nombre"></td>
                <td colspan="2" id="total"></td>
            </tr>
        </tfoot>

    </table>

    <!-- Boutons des opérations -->
    <div class="actions">

        <a href="index.php?json=1" class="console">
            Console Tableau
        </a>

        <button type="button" class="delete" onclick="ouvrirForm('supprimer')">
            Supprimer
        </button>

        <button type="button" class="update" onclick="ouvrirForm('modifier')">
            Modifier
        </button>

        <button type="button" class="add" onclick="ouvrirForm('ajouter')">
            Ajouter
        </button>

    </div>

    <!-- Formulaire unique : remplace formAdd.php, formUpdate.php et formDelete.php -->
    <div id="panneau">
        <h2 id="titreForm"></h2>
        <form id="formPerson">

            <!-- Identifiant (modifier / supprimer) -->
            <div class="champ">
                <label for="form_id">id:</label>
                <input type="number" name="valId" id="form_id" min="1" step="1" required>
            </div>

            <!-- Nom (VARCHAR(20)) -->
            <div class="champ">
                <label for="form_nom">Nom:</label>
                <input type="text" name="valNom" id="form_nom" maxlength="20" required>
            </div>

            <!-- Prénom (VARCHAR(20)) -->
            <div class="champ">
                <label for="form_prenom">Prénom:</label>
                <input type="text" name="valPrenom" id="form_prenom" maxlength="20" required>
            </div>

            <!-- Points (FLOAT) -->
            <div class="champ">
                <label for="form_points">Points:</label>
                <input type="number" name="valPoints" id="form_points" step="any" required>
            </div>

            <button type="submit" id="btnValider"></button>
            <!-- Annuler : referme le formulaire sans rien enregistrer -->
            <button type="button" onclick="fermerForm()">Annuler</button>
        </form>
    </div>

    <!-- Message d'erreur éventuel -->
    <div id="message"></div>

    <script>

        // Mode courant du formulaire : "ajouter", "modifier" ou "supprimer"
        let modeCourant = "";

        // Champs affichés selon le mode
        const champsParMode = {
            ajouter:   ["valNom", "valPrenom", "valPoints"],
            modifier:  ["valId", "valNom", "valPrenom", "valPoints"],
            supprimer: ["valId"]
        };
        const titres  = { ajouter: "Ajouter une personne",
                          modifier: "Modifier une personne",
                          supprimer: "Supprimer une personne" };
        const boutons = { ajouter: "Insérer", modifier: "Edit", supprimer: "Supprimer" };

        // Protège l'affichage contre l'injection de HTML
        function esc(texte) {
            return String(texte).replace(/[&<>"']/g, c => ({
                "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
            }[c]));
        }

        // Récupérer les données depuis le fichier PHP (lire) et remplir le tableau
        function charger() {
            fetch("index.php?lire=1")
                .then(response => response.json())
                .then(persons => {

                    // Récupérer le corps du tableau et le vider avant de le remplir
                    let table = document.getElementById("tablePersons");
                    table.innerHTML = "";

                    // Initialiser le total des points
                    let total = 0;

                    // Parcourir les personnes
                    persons.forEach(person => {

                        // Créer une nouvelle ligne
                        let row = document.createElement("tr");

                        // Ajouter les données dans la ligne
                        row.innerHTML = `
                            <td>${esc(person.id)}</td>
                            <td>${esc(person.nom)}</td>
                            <td>${esc(person.prenom)}</td>
                            <td>${esc(person.points)}</td>
                        `;

                        // Ajouter la ligne au tableau
                        table.appendChild(row);

                        // Calculer le total des points
                        total += Number(person.points);

                    });

                    // Afficher le nombre de lignes
                    document.getElementById("nombre").textContent =
                        persons.length + " ligne(s)";

                    // Afficher le total des points
                    document.getElementById("total").textContent =
                        "Total point(s) = " + total;

                })
                .catch(error => {
                    console.error("Erreur :", error);
                });
        }

        // Ouvrir le formulaire dans le mode demandé (sans changer de page)
        function ouvrirForm(mode) {
            modeCourant = mode;
            document.getElementById("formPerson").reset();
            document.getElementById("message").textContent = "";

            // Afficher seulement les champs utiles pour ce mode
            document.querySelectorAll("#formPerson .champ").forEach(div => {
                let input = div.querySelector("input");
                let visible = champsParMode[mode].includes(input.name);
                div.style.display = visible ? "" : "none";
                input.disabled = !visible;   // un champ désactivé n'est pas envoyé
            });

            document.getElementById("titreForm").textContent = titres[mode];
            document.getElementById("btnValider").textContent = boutons[mode];
            document.getElementById("panneau").style.display = "block";
        }

        // Fermer le formulaire (bouton Annuler)
        function fermerForm() {
            document.getElementById("panneau").style.display = "none";
        }

        // Envoi du formulaire en AJAX : pas de rechargement de la page
        document.getElementById("formPerson").addEventListener("submit", function (e) {
            e.preventDefault();   // empêche le changement de page

            // Données du formulaire + action à faire
            let donnees = new FormData(this);
            donnees.append("action", modeCourant);

            fetch("index.php", { method: "POST", body: donnees })
                .then(response => response.json())
                .then(resultat => {
                    if (resultat.erreur) {
                        // Afficher l'erreur renvoyée par PHP
                        document.getElementById("message").textContent = resultat.erreur;
                    } else {
                        // Succès : fermer le formulaire et rafraîchir le tableau
                        fermerForm();
                        charger();
                    }
                })
                .catch(error => {
                    console.error("Erreur :", error);
                });
        });

        // Charger le tableau au démarrage de la page
        charger();

    </script>

</body>
</html>