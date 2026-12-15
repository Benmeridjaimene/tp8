<?php
/* ============================================================
   addPerson.php : insère une personne dans la table person
   de la base db_persons, avec les données reçues de formAdd.php.
   Puis redirige vers la page principale (index.html).
   ============================================================ */

// Paramètres du serveur SGBD imposés par l'énoncé
$host     = "localhost";
$port     = 3306;
$user     = "root";
$password = "";            // mot de passe vide
$dbname   = "db_persons";  // base créée à l'exercice 4

// Fait lever une exception en cas d'erreur MySQL (gérée plus bas)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Ce script n'accepte que les données envoyées en POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formAdd.php");
    exit;
}

// Récupération des données du formulaire (names : valNom, valPrenom, valPoints)
$valNom    = trim($_POST["valNom"]    ?? "");
$valPrenom = trim($_POST["valPrenom"] ?? "");
$valPoints = trim($_POST["valPoints"] ?? "");

// Vérification des données avant l'insertion
if ($valNom === "" || $valPrenom === "" || !is_numeric($valPoints)
    || mb_strlen($valNom) > 20 || mb_strlen($valPrenom) > 20) {
    echo '<link rel="stylesheet" href="style.css">';
    echo '<p class="erreur">Données invalides : nom et prénom (20 caractères max) '
       . 'et un nombre pour les points sont obligatoires. '
       . '<a href="formAdd.php">Retour au formulaire</a></p>';
    exit;
}

try {
    // Connexion à MySQL
    $conn = new mysqli($host, $user, $password, $dbname, $port);
    $conn->set_charset("utf8mb4");

    // Requête préparée (protège contre l'injection SQL).
    // La colonne id n'est pas auto-incrémentée dans la table de l'énoncé,
    // donc le nouvel id = (plus grand id existant) + 1.
    $stmt = $conn->prepare(
        "INSERT INTO person (id, nom, prenom, points)
         SELECT COALESCE(MAX(id), 0) + 1, ?, ?, ? FROM person"
    );

    // "ssd" : string, string, double
    $points = (float) $valPoints;
    $stmt->bind_param("ssd", $valNom, $valPrenom, $points);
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