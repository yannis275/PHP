<?php
require_once '../config/db.php';

/**
 * Récupère tous les articles du blog
 * VOTRE MISSION : Complétez la requête SQL et la récupération des données
 */
function getAllArticles() {
    $db = getDatabase();
    
    // TODO : Écrivez la requête SQL pour récupérer tous les articles
    // Indice : SELECT * FROM ... ORDER BY ...
    $sql = "SELECT * FROM articles ORDER BY date_creation DESC"; 
    
    $stmt = $db->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Ajoute un nouvel article
 * VOTRE MISSION : Écrivez la requête préparée d'insertion
 */
function addArticle($titre, $contenu) {
    $db = getDatabase();
    
    // TODO : Préparez et exécutez la requête d'insertion
    // Indice : INSERT INTO articles (titre, contenu) VALUES (?, ?)
    $stmt = $db->prepare("INSERT INTO articles (titre, contenu) VALUES (?, ?)");
    $stmt->execute([$titre, $contenu]);
    // Votre code ici...
    
    return true; // Retourner true si succès
}

/**
 * Supprime un article par son ID
 * VOTRE MISSION : Implémentez la suppression sécurisée
 */
function deleteArticle($id) {
$db = getDatabase();

$stmt = $db->prepare("DELETE FROM articles WHERE id = ?");

$stmt->execute([$id]);
}

/**
 * Fonction utilitaire : nettoie les données utilisateur
 * Cette fonction est donnée comme exemple de sécurité
 */
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>
