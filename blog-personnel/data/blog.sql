-- Création de la base de données
CREATE DATABASE IF NOT EXISTS blog_personnel;
USE blog_personnel;

-- Table des articles
CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    contenu TEXT NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Données de test
INSERT INTO articles (titre, contenu) VALUES 
('Mon premier article', 'Bienvenue sur mon blog ! Ceci est mon premier article.'),
('Apprendre PHP', 'PHP est un langage formidable pour créer des sites web dynamiques.'),
('Organisation de projet', 'Il est crucial de bien organiser son code dès le début.');
