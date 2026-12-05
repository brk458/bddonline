<?php
require 'connexion.php';

$sql = "UPDATE etudiants
        SET nom=?, prenom=?, pays=?, contact=?, quartier=?, anniv=?, statut=?
        WHERE id=?";
$pdo->prepare($sql)->execute([
    trim($_POST['nom']), trim($_POST['prenom']), trim($_POST['pays']),
    trim($_POST['contact']), trim($_POST['quartier']), trim($_POST['anniv']),
    $_POST['statut'], $_POST['id']
]);

header('Location: affich.php');
exit;
?>