<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de Profil</title>
</head>

<body>
    <form action="traitement.php" method="POST">

        <label for="pseudo">Pseudo :</label>
        <input type="text" id="pseudo" name="pseudo" maxlength="20" required>

        <label for="age">Âge :</label>
        <input type="number" id="age" name="age">

        <label for="ville">Ville :</label>
        <input type="text" id="ville" name="ville">

        <button type="submit">Soumettre</button>
    </form>
</body>

</html>