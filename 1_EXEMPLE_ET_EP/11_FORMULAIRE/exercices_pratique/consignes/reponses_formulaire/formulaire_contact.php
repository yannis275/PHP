<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de Contact</title>
    </head>
    
    <body>
       <form action="traitement.php" method="POST">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom">
        
        <label for="email">Email :</label>
        <input type="email" id="email" name="email">

        <label for="message">Message :</label>
        <textarea id="message" name="message"></textarea>

        <label for="biographie">Biographie :</label>
        <textarea id="biographie" name="biographie"></textarea>

        <button type="submit">Envoyer</button>
    </form>
</html>