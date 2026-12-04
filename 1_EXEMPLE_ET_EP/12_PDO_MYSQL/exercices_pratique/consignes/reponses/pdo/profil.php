<?php 

require_once "connexion.php";

$declaration = $connexionBDD->query("SELECT * FROM users WHERE id = 1");

$utilisateur = $declaration->fetch(PDO::FETCH_ASSOC);

$declaration = $connexionBDD->query("SELECT * FROM posts WHERE user_id = 1 ORDER BY created_at DESC limit 5");

$publications = $declaration->fetchALL(PDO::FETCH_ASSOC);


$declaration = $connexionBDD->query("SELECT comments.content, users.username FROM comments INNER JOIN posts ON comments.post_id = posts.id 
INNER JOIN users ON comments.user_id = users.id WHERE posts.user_id = 1 ORDER BY comments.created_at DESC LIMIT 3");

$commentaires = $declaration->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset = "UTF-8">
        <title>Profil Utilisateur</title>
    </head>
    <body>
        <h1>Profil de <?php echo $utilisateur["username"]; ?></h1>
        <h2>Mes publications</h2>
        <?php foreach ($publications as $publication) : ?>
            <p>
                <?php echo $publication["content"]; ?>
            </p>
            <?php endforeach; ?> 
            <h2>Derniers commentaires</h2>
            <?php foreach ($commentaires as $commentaire) : ?>
                <p>
                    <?php echo $commentaire["username"]; ?> : 
                    <?php echo $commentaire["content"]; ?>
                </p>
                <?php endforeach; ?>
    </body>
</html>