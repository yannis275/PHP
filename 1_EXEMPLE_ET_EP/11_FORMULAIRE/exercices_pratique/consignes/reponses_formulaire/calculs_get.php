<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcul simple</title>
</head>
<body>
  <?php
  // formulaire pour choisir un nombre et une opération
    ?>
    <form action='traitement.php' method='GET'>
        <label for="nombre">Nombre :</label>
        <input type="number" id="nombre" name="nombre">

        <label for="operation">Opération :</label>
        <select id="operation" name="operation">
            <option value="multiplier">Multiplier par 2</option>
            <option value="diviser">Diviser par 2</option>
        </select>
        <!-- On envoie le formulaire --> 
         <button type="submit">Calculer</button>
    </form>
</body>
</html>