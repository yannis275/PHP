<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php
    // Recuperer la connexion a la base de donnees
    require_once "connexion.php";
    $declaration = $connexionBDD->query("SELECT id, username FROM users");
    $utilisateurs = $declaration->fetchAll(PDO::FETCH_ASSOC);
    echo "<ul>";
    foreach ($utilisateurs as $utilisateur) {
        $elementHTML = sprintf("<li><a href='page-profil.php?id=%d'>%d - %s</a></li>", $utilisateur['id'], $utilisateur['id'], $utilisateur['username']);
        // echo "<li><a href='page-profil.php?id='" . $utilisateur["id"] . "'>" . $utilisateur["id"] . " - " . $utilisateur["username"] . "</a></li>";
        echo $elementHTML;
    }
    echo "</ul>";

    // Récupérer les informations de l'utilisateur avec l'id 1
    $declaration = $connexionBDD->query("SELECT * FROM users WHERE id = 1");

    // On recupere les informations
    $utilisateur = $declaration->fetch(PDO::FETCH_ASSOC);

    // On affiche les informations
    echo "<pre>";
    print_r($utilisateur);
    echo "</pre>";
    // Compter les posts de l'user 1
    $declaration = $connexionBDD->query("SELECT COUNT(*)  FROM posts WHERE user_id = 1");

    // On recupere le nombre de posts 
    $nombreDePosts = $declaration->fetchColumn();

    // On affiche les resultats
    echo "Nombre de publications : " . $nombreDePosts;

    // OOn recupere les posts de l'user 1
    $declaration = $connexionBDD->query("SELECT content, created_at fROM posts WHERE user_id = 1");

    // On recupere les resultats
    $posts = $declaration->fetchAll(PDO::FETCH_ASSOC);

    // On affiche les resultats
    echo "<pre>";
    foreach ($posts as $post) {
        echo "contenu : " . $post["content"] . "\n";
        echo "date de creation : " . $post["created_at"] . "\n";
        echo "<hr>";
    }
    echo "<pre>";

    // On recupere les 5 derniers commentaires
    $declaration = $connexionBDD->query("SELECT * FROM comments ORDER BY created_at DESC LIMIT 5"); // ODER BY created_at DESC : on utilise pour classer les commentaires du plus recent au plus ancien
    $comments = $declaration->fetchALL(PDO::FETCH_ASSOC);
    echo "<pre>";

    // On affiche le contenu
    foreach ($comments as $comment) {
        echo 'Commentaire : ' . $comment['content'] . "\n";
        echo "Auteur ID : " . $comment["user_id"] . "\n";
        echo "Publication ID : " . $comment["post_id"] . "\n";
        echo "<hr>";
    }
    echo "<pre>";

    // on prepare la requete pour ajouter un post
    $declaration = $connexionBDD->prepare("INSERT INTO posts (user_id, content) VALUES (1, 'Mon premier post !')");

    //On execute la requete
    $declaration->execute();

    // On recupere et affiche l'ID du nouveau post avec lastInsertId qui va recuperer le dernier ID
    $idPublication = $connexionBDD->lastInsertId();
    echo "Nouvelle publication créée avec l'ID : " . $idPublication;
    echo "<hr>";
    echo "<pre>";

    // on prepare la requete pour ajouter un commentaire
    $declaration = $connexionBDD->prepare("INSERT INTO comments (post_id, user_id, content) VALUES (1, 2, 'Super post !')"); // ( a corrigeer car a chaque actualisation de page, creer un nouveau commentaire)
    $declaration->execute();

    // On reecupere l'ID du commentaire
    $idCommentaire = $connexionBDD->lastInsertId();
    echo "Nouveau commentaire cree avec l'ID : " . $idCommentaire;
    $declaration = $connexionBDD->query("SELECT * FROM comments WHERE id = $idCommentaire");
    $commentaire = $declaration->fetch(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($commentaire);
    echo "<pre>";

    // On recupere le contenu et son auteur et on affiche le resultat
    $declaration = $connexionBDD->query("SELECT posts.content, users.username FROM posts INNER JOIN users ON posts.user_id = users.id WHERE posts.id = 1 ");
    $publication = $declaration->fetch(PDO::FETCH_ASSOC);
    echo "<pre>";
    echo "Publication : " . $publication["content"] . "\n";  // "\n" pour revenir a la ligne
    echo ' Auteur : ' . $publication["username"];
    echo "<pre>";

    // On receupere les commentaires du post 1
    $declaration = $connexionBDD->query("SELECT comments.content, users.username FROM comments INNER JOIN users ON comments.user_id = users.id WHERE comments.post_id = 1");

    // on recupere les résultats
    $commentaires = $declaration->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    foreach ($commentaires as $commentaire) {
        echo 'Commentaire : ' . $commentaire["content"] . "\n";
        echo 'Auteur : ' . $commentaire["username"] . "\n";
        echo "<hr>";
    }
    echo "<pre>";

    // Compter les posts d'Alice
    $declaration = $connexionBDD->query("SELECT COUNT(*) FROM posts WHERE user_id = 1");

    // on recupere le nombre de posts
    $nombrePublications = $declaration->fetchColumn();

    // Compter les commentaires d'Alicee
    $declaration = $connexionBDD->query("SELECT COUNT(*) FROM comments AS c INNER JOIN posts AS p ON c.post_id = p.id WHERE p.user_id = 1");

    // On recupere le nombre de commentaire
    $nombreCommentaires = $declaration->fetchColumn();


    // On calcule la moyenne de commentairess par post
    $moyenneCommentaires = $nombreCommentaires / $nombrePublications;

    // On affiche la moyenne 
    echo " Moyenne de commentaires par posts : " . $moyenneCommentaires;
    ?>

</body>

</html>