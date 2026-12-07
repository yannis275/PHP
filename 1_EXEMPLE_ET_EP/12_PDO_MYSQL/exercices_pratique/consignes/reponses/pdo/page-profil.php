<?php
// Vérification de la présence et de la validité de l'ID
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    echo "NON !!!";
    die();
}

require_once "connexion.php";

$userId = intval($_GET['id']);

try {
    // 1. Récupération de l'utilisateur
    $declarationRequete = $connexionBDD->prepare("SELECT id, username, created_at FROM users WHERE id = :user_id");
    $declarationRequete->execute([
        'user_id' => $userId
    ]);
    $utilisateurRecuperer = $declarationRequete->fetch(PDO::FETCH_ASSOC);

    if (!$utilisateurRecuperer) {
        die("Utilisateur introuvable.");
    }

    // 2. Récupération des posts de l'utilisateur (du plus récent au plus ancien)
    $requetePosts = $connexionBDD->prepare("SELECT * FROM posts WHERE user_id = :get_user_id ORDER BY id DESC");
    $requetePosts->execute([
        'get_user_id' => $userId
    ]);
    $postsUtilisateur = $requetePosts->fetchAll(PDO::FETCH_ASSOC);
} catch (\Throwable $th) {
    echo "Erreur de base de données : " . htmlspecialchars($th->getMessage());
    die();
}

// Formatage de la date d'inscription
$dateInscription = date('d/m/Y à H:i', strtotime($utilisateurRecuperer['created_at']));
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil de <?= htmlspecialchars($utilisateurRecuperer['username']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <!-- Carte de profil -->
                <div class="card shadow-sm border-0 rounded-3 mb-4">

                    <!-- En-tête -->
                    <div class="card-header bg-primary text-white text-center py-4 rounded-top-3">
                        <div class="bg-white text-primary rounded-circle d-inline-flex align-items-center justify-content-center fw-bold fs-3 mb-2" style="width: 64px; height: 64px;">
                            <?= strtoupper(substr(htmlspecialchars($utilisateurRecuperer['username']), 0, 1)) ?>
                        </div>
                        <h1 class="h4 mb-0"><?= htmlspecialchars($utilisateurRecuperer['username']) ?></h1>
                        <small class="text-white-50">Membre de la plateforme</small>
                    </div>

                    <!-- Corps : Liste des attributs SQL -->
                    <div class="card-body p-4">
                        <h2 class="h6 text-uppercase text-muted mb-3">Informations du compte</h2>

                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="fw-semibold text-secondary">Identifiant (ID)</span>
                                <span class="badge bg-secondary rounded-pill">#<?= htmlspecialchars($utilisateurRecuperer['id']) ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="fw-semibold text-secondary">Nom d'utilisateur</span>
                                <span class="text-dark fw-medium"><?= htmlspecialchars($utilisateurRecuperer['username']) ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="fw-semibold text-secondary">Date de création</span>
                                <span class="text-dark"><?= htmlspecialchars($dateInscription) ?></span>
                            </li>
                        </ul>
                    </div>

                    <!-- Pied de carte -->
                    <div class="card-footer bg-white border-top-0 text-end pb-3 px-4">
                        <a href="exercices.php" class="btn btn-outline-secondary btn-sm">Retour à l'accueil</a>
                    </div>

                </div>

                <!-- Section des publications (Posts) -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Publications</h2>
                    <span class="badge bg-primary rounded-pill"><?= count($postsUtilisateur) ?></span>
                </div>

                <?php if (empty($postsUtilisateur)): ?>
                    <div class="alert alert-secondary text-center border-0 shadow-sm" role="alert">
                        Cet utilisateur n'a encore rien publié.
                    </div>
                <?php else: ?>
                    <div class="vstack gap-3">
                        <?php foreach ($postsUtilisateur as $post): ?>
                            <div class="card shadow-sm border-0 rounded-3">
                                <div class="card-body p-4">

                                    <!-- Titre du post (si la colonne 'title' existe) -->
                                    <?php if (!empty($post['title'])): ?>
                                        <h3 class="h6 fw-bold mb-2"><?= htmlspecialchars($post['title']) ?></h3>
                                    <?php endif; ?>

                                    <!-- Contenu du post (adaptez 'content' si votre colonne s'appelle 'body' ou 'message') -->
                                    <p class="card-text text-body mb-3">
                                        <?= nl2br(htmlspecialchars($post['content'] ?? '')) ?>
                                    </p>

                                    <!-- Pied du post : Date et ID -->
                                    <div class="d-flex justify-content-between align-items-center text-muted small border-top pt-2">
                                        <span>Post #<?= htmlspecialchars($post['id']) ?></span>
                                        <?php if (!empty($post['created_at'])): ?>
                                            <span>Publié le <?= date('d/m/Y à H:i', strtotime($post['created_at'])) ?></span>
                                        <?php endif; ?>
                                    </div>

                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

</body>

</html>