<?php
require_once '../includes/functions.php';

// Variables pour les messages
$message = '';
$error = '';

// Traitement du formulaire d'ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add') {

        $titre = cleanInput($_POST['titre']);
        $contenu = cleanInput($_POST['contenu']);

        if (!empty($titre) && !empty($contenu)) {
            addArticle($titre, $contenu);
            $message = "Article ajouté avec succès !";
        } else {
            $error = "Veuillez remplir tous les champs";
        }
    }

    if (isset($_POST['action']) && $_POST['action'] === 'delete') {
        // TODO : Récupérez l'ID à supprimer
        $id = $_POST['id'];
        // TODO : Appelez la fonction deleteArticle()
        deleteArticle($id);
        $message = "Article supprime avec succès !";
    
}
}
// Récupération des articles pour affichage
$articles = getAllArticles();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Blog Personnel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .article {
            border: 1px solid #ddd;
            margin: 20px 0;
            padding: 15px;
            border-radius: 5px;
        }

        .form-group {
            margin: 10px 0;
        }

        input,
        textarea {
            width: 100%;
            padding: 8px;
        }

        button {
            background: #007cba;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 3px;
        }

        .message {
            color: green;
            font-weight: bold;
        }

        .error {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h1>Mon Blog Personnel</h1>

    <?php if ($message): ?>
        <p class="message"><?= $message ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <!-- Formulaire d'ajout d'article -->
    <h2>Ajouter un article</h2>
    <form method="POST">
        <input type="hidden" name="action" value="add">

        <div class="form-group">
            <label>Titre :</label>
            <input type="text" name="titre" required>
        </div>

        <div class="form-group">
            <label>Contenu :</label>
            <textarea name="contenu" rows="6" required></textarea>
        </div>

        <button type="submit">Publier l'article</button>
    </form>

    <!-- Affichage des articles -->
    <h2>Mes articles</h2>
    <?php if (empty($articles)): ?>
        <p>Aucun article pour le moment.</p>
    <?php else: ?>
        <?php foreach ($articles as $article): ?>
            <div class="article">
                <h3><?= htmlspecialchars($article['titre']) ?></h3>
                <p><?= nl2br(htmlspecialchars($article['contenu'])) ?></p>
                <p><small>Publié le : <?= date('d/m/Y H:i', strtotime($article['date_creation'])) ?></small></p>

                <!-- TODO : Ajoutez un formulaire de suppression -->
                <!-- Indice : formulaire avec method="POST", input hidden pour l'action et l'ID -->
                <form method="POST">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $article['id'] ?>">
                    <button type="submit">Supprimer</button>
                </form>

            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</body>

</html>