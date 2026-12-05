<?php
session_start();
if (!isset($_SESSION['identifiant'])) { header('Location: login.php'); exit; }
require 'connexion.php';

$T = $pdo->query("SELECT * FROM etudiants ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
?>

<htlm>
    <head>
        <title>Base de données</title>

        <style>
      body{
        padding: 0;
        margin: 0;
        font-family: Arial, serif;
        background: linear-gradient(45deg,#064393,#0f6066);
        weight: 100vh;
        display: flex;
        justify-content: center;
        align-items: auto;

      }

      .table{
        width: 80%;
        border-collapse: collapse;
        margin: 20px auto;
        font-family: arial;
      }

      th {
    background-color: #2a5298;
    color: white;
    padding: 12px;
}

td {
    border: 1px solid #ddd;
    padding: 15px;
    text-align: center;
    background-color: #066a5975
}

      </style>
    </head>

<h1 align="center"> <strong><u>Liste d'étudiants :</u></strong></h1>

<h2 align="center">
<?php echo "Bonjour <strong>" .$_SESSION['identifiant']." !!!"."</strong>";
?> </h2>
<div class="table">
<table border='1'  width=340 align="center">
    <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Pays</th>
        <th>contact</th>
        <th>Quartier</th>
        <th>anniversaire</th>
        <th>statut</th>
        <td colspan="2"><a href="ajout.php">>>add</a></td>
    </tr>
 <?php foreach ($T as $e) { ?>
<tr>
    <td><?= htmlspecialchars($e['nom']) ?></td>
    <td><?= htmlspecialchars($e['prenom']) ?></td>
    <td><?= htmlspecialchars($e['pays']) ?></td>
    <td><?= htmlspecialchars($e['contact']) ?></td>
    <td><?= htmlspecialchars($e['quartier']) ?></td>
    <td><?= htmlspecialchars($e['anniv']) ?></td>
    <td><?= htmlspecialchars($e['statut']) ?></td>
    <td><a href="modifier.php?id=<?= $e['id'] ?>">edit</a></td>
    <td><a href="supprimer.php?id=<?= $e['id'] ?>"
           onclick="return confirm('Supprimer cet étudiant ?')">delete</a></td>
</tr>
<?php } ?>
    
</table>
</div>

</htlm>