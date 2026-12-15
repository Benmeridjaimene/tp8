
<?php

// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "db_persons");

// Vérifier la connexion
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Définir le type de contenu JSON
header("Content-Type: application/json; charset=UTF-8");

// Récupérer toutes les personnes
$sql = "SELECT * FROM person";
$result = $conn->query($sql);

// Initialiser le tableau des personnes
$persons = [];

// Parcourir les résultats
while ($row = $result->fetch_assoc()) {
    $persons[] = $row;
}

// Convertir les données en JSON
echo json_encode($persons, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

// Fermer la connexion
$conn->close();

?>
