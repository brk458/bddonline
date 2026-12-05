<?php
require 'connexion.php';

$stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id = ?");
$stmt->execute([$_GET['id'] ?? 0]);
$e = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$e) { header('Location: affich.php'); exit; }

$statut = ["ancien" => "", "nouveau" => ""];
$statut[$e['statut']] = "selected";
?>
<htlm>
    <head>
        <title>Ajout d'étudiant</title>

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

    .ajout{
        margin: 10px;
        padding: 20px;
        width: 450px;
        border-radius: 10px;
        background: #113436;
        box-shadow: 0 10px 30px rgba(0,0,0,1);
        text-align: center;
      }

         .ajout button{
        margin: 10px;
        padding: 10px;
        width: 170px;
        border: 1px solid; 
        border-radius: 8px;
        background: rgb(11, 100, 69);
        font-size: 20px;
        font-weight:bold;
        box-shadow: 0 10px 15px rgba(0,0,0,1);
      }

       th {
    
    padding: 12px;
    
}

td {
    padding: 12px;
}
      
     .ajout input{
        margin: 5px;
        padding: 12px;
        width: 170px;
       
      } 

      .ajout select{
        margin: 5px;
        padding: 12px;
        width: 170px;
      }

        </style>
    </head>
<center>
    <div class="ajout">
    <form action="form_edit.php" method="post">
    <h1><u>Modifier :</u></h1>
    <input type="hidden" name="id" value="<?= $e['id'] ?>">

    Nom <input type="text" name="nom" value="<?= htmlspecialchars($e['nom']) ?>" required><br><br>
    Prénom <input type="text" name="prenom" value="<?= htmlspecialchars($e['prenom']) ?>" required><br><br>
    Pays <input type="text" name="pays" value="<?= htmlspecialchars($e['pays']) ?>" required><br><br>
    Contact <input type="text" name="contact" value="<?= htmlspecialchars($e['contact']) ?>" required><br><br>
    Quartier <input type="text" name="quartier" value="<?= htmlspecialchars($e['quartier']) ?>" required><br><br>
    Anniversaire <input type="text" name="anniv" value="<?= htmlspecialchars($e['anniv']) ?>" required><br><br>

    Statut <select name="statut">
        <option value="ancien" <?= $statut['ancien'] ?>>ancien</option>
        <option value="nouveau" <?= $statut['nouveau'] ?>>nouveau</option>
    </select><br><br>

    <button type="submit">Enregistrer</button>
    <button type="reset">Annuler</button>
</form>
    </div>
</center>

</htlm>
