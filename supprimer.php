<?php
require 'connexion.php';

$pdo->prepare("DELETE FROM etudiants WHERE id = ?")->execute([$_GET['id'] ?? 0]);

header('Location: affich.php');
exit;
?>