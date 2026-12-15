<?php
/* ============================================================
   updatePerson.php : met à jour une personne de la table person
   (base db_persons) avec les données reçues de formUpdate.php.
   Puis redirige vers la page principale (index.html).
   ============================================================ */

// Paramètres du serveur SGBD imposés par l'énoncé
$host     = "localhost";
$port     = 3306;
$user     = "root";
$password = "";            // mot de passe vide
$dbname   = "db_persons";

// Fait lever une exception en cas d'erreur MySQL (gérée plus bas)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Ce script n'accepte que les données envoyées en POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formUpdate.php");
    exit;
}

// Récupération des données du formulaire
// (names : valId, valNom, valPrenom, valPoints)
$valId     = trim($_POST["valId"]     ?? "");
$valNom    = trim($_POST["valNom"]    ?? "");
$valPrenom = trim($_POST["valPrenom"] ?? "");
$valPoints = trim($_POST["valPoints"] ?? "");

// Vérification des données avant la mise à jour
if (!ctype_digit($valId) || $valNom === "" || $valPrenom === "" || !is_numeric($valPoints)
    || mb_strlen($valNom) > 20 || mb_strlen($valPrenom) > 20) {
    echo '<link rel="stylesheet" href="style.css">';
    echo '<p class="erreur">Données invalides : id (entier), nom et prénom '
       . '(20 caractères max) et points (nombre) sont obligatoires. '
       . '<a href="formUpdate.php">Retour au formulaire</a></p>';
    exit;
}

try {
    // Connexion à MySQL
    $conn = new mysqli($host, $user, $password, $dbname, $port);
    $conn->set_charset("utf8mb4");

    // Requête préparée : modifie la ligne qui a l'id demandé
    $stmt = $conn->prepare(
        "UPDATE person SET nom = ?, prenom = ?, points = ? WHERE id = ?"
    );

    // "ssdi" : string, string, double, integer
    $points = (float) $valPoints;
    $id     = (int) $valId;
    $stmt->bind_param("ssdi", $valNom, $valPrenom, $points, $id);
    $stmt->execute();

    // Fermeture du statement et de la connexion
    $stmt->close();
    $conn->close();

    // Redirection vers la page principale
    header("Location: index.html");
    exit;

} catch (mysqli_sql_exception $e) {
    // Erreur MySQL (serveur arrêté, base absente...)
    echo '<link rel="stylesheet" href="style.css">';
    echo '<p class="erreur">Erreur MySQL : ' . htmlspecialchars($e->getMessage())
       . ' <a href="index.html">Retour</a></p>';
}