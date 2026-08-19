<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style1.css">
    <title>PRENDRE VOTRE RENDEZ-VOUS</title>
</head>
<body>
     <header>
          <img src="img/lg.png" alt="" width="90px" height="90px">
        <nav>
            <a href="index.php" target="_blank">ACCUEIL</a>
            <a href="rendezVous.php" target="_blank">RDV</a>
        </nav>
    </header>
    <main>
        <div>
            <form  action="submit.php" method="POST">
                <label for="">prenom</label>
                <input type="text" name="prenom" placeholder="saisissez votre prénom" required>&nbsp;&nbsp;
                <label for="">nom</label>&nbsp;
                <input type="text" name="nom" placeholder="saisissez votre nom" required>&nbsp;&nbsp;
                <label for="">Adresse</label>
                <input type="email" name="email" placeholder="saisissez votre Adresse email" required> <br> 
                <label for="">profession</label>&nbsp;
                <input type="text" name="profession" placeholder="saisissez votre profession" required> &nbsp;&nbsp;
                <label for="">numéro de téléphone</label>
                <input type="tel" name="contact" placeholder="saisissez votre contact" required>&nbsp;&nbsp;
                <label for="">choisier la date</label>&nbsp;
                <input type="date" name="date" placeholder="choisier la date du rendez-vous" required><br> 
                <label for="">heure</label>&nbsp;
                <input type="time" name="heure" placeholder="choisier heure de rendez-vous" required>&nbsp;&nbsp;
                <label for="">sélection la personne de votre RDV</label>
                <select name="personnelle" id="" requireds>
                    <option value="" disabled selected hidden>-- Choisissez une personne --</option>
                    <option value="PDG"> PDG</option>
                    <option value="Directeur Général (DG)"> Directeur Général (DG)</option>
                    <option value="Directeur de Département ">Directeur de Département </option>
                    <option value="Directeur de Branche">Directeur de Branche</option>
                    <option value="Responsable de Service">Responsable de Service</option>
                    <option value="Chef de Projet">Chef de Projet</option>
                    <option value="Manager d'Équipe">Manager d'Équipe </option>
                    <option value="Chef d'Équipe ou Superviseur">Chef d'Équipe ou Superviseur</option>
                    <option value="Technicien">Technicien</option>
                    <option value="Assistant">Assistant</option>
                </select><br>
                <div class="bt"> <button type="submit">valide</button></div>
            </form>  
        </div>
    </main>
    <footer>
        <a href="" target="_blank">email</a>
    </footer>
</body>
</html>