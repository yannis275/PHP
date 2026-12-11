<?php
function getDatabase()
{
    static $pdo = null;

    if ($pdo === null) {
        $host = 'mariadb-dev';
        $dbname = 'blog_personnel';
        $username = 'root';
        $password = 'my-secret-pw'; // Ajustez selon votre configuration

        try {
            $pdo = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8",
                $username,
                $password,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }

    return $pdo;
}
