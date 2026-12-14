 <?php

    //  declare(strict_types=1);

    $id = (int) ($argv[1] ?? 0);
    echo $id . "\n";
    $pdo = new PDO(
        'mysql:host=mariadb-dev;dbname=main-database;charset=utf8mb4',
        'contacts_user',
        'SecurePass2024!',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );


    $statement = $pdo->prepare('SELECT id, nom, prenom, email, telephone FROM contacts WHERE id = :id');

    $statement->execute(['id' => $id]);

    $row = $statement->fetch(PDO::FETCH_ASSOC);

    if ($row === false) {
        echo "Contact introuvable.\n";
        exit(1);
    }


    echo $row['nom'] . ' - ' . $row['email'] . "\n";
    print_r($row);
