<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
</head>
<body>
    <h1>Formulaire d'inscription</h1>

    <form action="traitement.php" method="post">
        <label for ="pseudo">Pseudo :</label>
        <input type="text" id="pseudo" name="pseudo" maxlength="30" required>>
        <br>
        <label for="email">Email :</label>
        <input type="email" id="email" name="email">
        <br>
        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>
        <br>
        <label for='confirm_password'>Confirmer le mot de passe :</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
        <br>
        <label for="date_naissance">Date de naissance :</label>
        <input type="date" id="date_naissance" name="date_naissance">
        <br>

        <button type="submit">S'inscrire</button>
    </form>
</body>
</html>