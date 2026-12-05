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
    <form action="form_ajout.php" method="post">
        <h1><u>Nouveau jeune :</u></h1>
        Nom <input type="text" name="nom" placeholder="nom" required><br><br>

        Prénom <input type="text" name="prenom" placeholder="Prenom" required><br><br>

        Pays <input type="text" name="pays" placeholder="Prenom" required><br><br>
    
        contact <input type="text" name="contact" placeholder="Prenom" required><br><br>

        Quartier <input type="text" name="quartier" placeholder="moyenne" required><br><br>

        anniversaire <input type="text" name="anniv" placeholder="Prenom" required><br><br>

        statut <select name="statut" id="">
            <option value="ancien">ancien</option>
            <option value="nouveau">nouveau</option>
        </select><br><br>

       <button type="submit">Enregistrer</button> 
       <button type="reset">Annuler</button>
 
    </form>
    </div>
</center>

</htlm>