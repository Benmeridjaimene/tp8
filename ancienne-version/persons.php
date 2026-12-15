<?php
/* ============================================================
   persons.php : affiche le contenu de la table person
   (base db_persons) dans un tableau HTML (Exo 12).
   ============================================================ */

// Paramètres du serveur SGBD imposés par l'énoncé
$host     = "localhost";
$port     = 3306;
$user     = "root";
$password = "";            // mot de passe vide
$dbname   = "db_persons";

// Fait lever une exception en cas d'erreur MySQL (gérée plus bas)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Persons</title>
</head>
<body>
    <h1>Result:</h1>
    <?php
    try {
        // Connexion à MySQL
        $conn = new mysqli($host, $user, $password, $dbname, $port);
        $conn->set_charset("utf8mb4");

        // Lecture de toutes les lignes de la table person
        $resultat = $conn->query("SELECT id, nom, prenom, points FROM person ORDER BY id");

        echo '<table border="1">';
        // Une ligne <tr> par personne
        while ($ligne = $resultat->fetch_assoc()) {
            echo "<tr>";
            // htmlspecialchars évite l'injection de HTML dans la page
            echo "<td>" . htmlspecialchars($ligne["id"])     . "</td>";
            echo "<td>" . htmlspecialchars($ligne["nom"])    . "</td>";
            echo "<td>" . htmlspecialchars($ligne["prenom"]) . "</td>";
            echo "<td>" . htmlspecialchars($ligne["points"]) . "</td>";
            echo "</tr>";
        }
        echo "</table>";

        $conn->close();
    } catch (mysqli_sql_exception $e) {
        // Erreur MySQL (serveur arrêté, base absente...)
        echo "<p>Erreur MySQL : " . htmlspecialchars($e->getMessage()) . "</p>";
    }
    ?>
</body>
</html>