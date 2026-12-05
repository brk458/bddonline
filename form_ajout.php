<?php
require 'connexion.php';

$sql = "INSERT INTO etudiants (nom, prenom, pays, contact, quartier, anniv, statut)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$pdo->prepare($sql)->execute([
    trim($_POST['nom']), trim($_POST['prenom']), trim($_POST['pays']),
    trim($_POST['contact']), trim($_POST['quartier']), trim($_POST['anniv']),
    $_POST['statut']
]);

header('Location: affich.php');
exit;
?>