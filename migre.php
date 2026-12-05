<?php
require 'connexion.php';

$utilisateurs = json_decode(file_get_contents('utilisateurs.json'), true);

$stmt = $pdo->prepare("INSERT IGNORE INTO utilisateurs (identifiant, password) VALUES (?, ?)");
foreach ($utilisateurs as $u) {
    $stmt->execute([$u['identifiant'], password_hash($u['password'], PASSWORD_DEFAULT)]);
}
echo "Migration terminée : " . count($utilisateurs) . " utilisateurs.";
?>