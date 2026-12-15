<?php
header("Content-Type: application/json; charset=UTF-8");
$conn = new mysqli("localhost", "root", "", "db_persons");
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["erreur" => "Erreur de connexion"]);
    exit;
}
$sql = "SELECT id, nom, prenom, points FROM person";
$resultat = $conn->query($sql);
$person = [];
while ($ligne = $resultat->fetch_assoc()) {
    $person[] = $ligne;
}
echo json_encode($person, JSON_UNESCAPED_UNICODE);