<?php
session_start();
require 'connexion.php';

$id  = trim($_POST['id'] ?? '');
$mdp = $_POST['mdp'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE identifiant = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($mdp, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['identifiant'] = $user['identifiant'];
    header('Location: affich.php');
} else {
    header('Location: login.php');
}
exit;
?>       
       




