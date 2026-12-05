<htlm>
    <head>
    <title>Page de Connexion</title>
   
    <style>
      body{
        padding: 0;
        margin: 0;
        font-family: Arial, serif;
        background: linear-gradient(45deg,#064393,#0f6066);
        weight: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;

      }

      .page{
        margin: 10px;
        padding: 20px;
        width: 400px;
        border-radius: 10px;
        background: #113436;
        box-shadow: 0 10px 30px rgba(0,0,0,1);
        text-align: center;
      }

      .page h1{
        padding: 20px;
        color: rgb(3, 3, 3);
      }

      .page input{
        margin: 5px;
        padding: 10px;
        width: 300px;
        border: 1px solid black;
        border-radius: 10px;
      }

      .page button{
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
    </style>
    </head>
     <center>
<div class="page">
    <form action="traitement.php" method="post">
        <h1>Connexion</h1>
           
            <input type="text" name="id" placeholder="nom d'utilisateur" required><br><br>

            <input type="password" name="mdp" placeholder="mot de passe" required><br><br>

            <button type="submit">Se connecter</button>
       
    </form>
</div>
</center>
</htlm>
    


