<?php
/* ============================================================
   deletePerson.php : supprime une personne de la table person
   (base db_persons) avec l'id reçu de formDelete.php.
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
    header("Location: formDelete.php");
    exit;
}

// Récupération de l'id envoyé par le formulaire (name : valId)
$valId = trim($_POST["valId"] ?? "");

// L'id doit être un entier positif
if (!ctype_digit($valId)) {
    echo '<link rel="stylesheet" href="style.css">';
    echo '<p class="erreur">Id invalide : entrez un nombre entier. '
       . '<a href="formDelete.php">Retour au formulaire</a></p>';
    exit;
}

try {
    // Connexion à MySQL
    $conn = new mysqli($host, $user, $password, $dbname, $port);
    $conn->set_charset("utf8mb4");

    // Requête préparée : supprime la ligne qui a cet id
    $stmt = $conn->prepare("DELETE FROM person WHERE id = ?");
    $id = (int) $valId;
    $stmt->bind_param("i", $id);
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