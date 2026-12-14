# Quiz

1. Citez les trois rôles d'un script qui fait tout.
2. Que contient un DAO, et que ne contient-il jamais ?
3. Quel est l'avantage d'injecter PDO ?
4. Pourquoi un fichier de configuration est-il hors de public/ ?
5. Pourquoi ne montre-t-on pas getMessage() à l'utilisateur ?
6. Que retourne un delete sur un identifiant absent ?
7. Que signifie une requête préparée ?
8. Pourquoi deux DAO d'une même opération doivent-ils partager une connexion ?


1. : Accéder aux données, Coordonner et afficher
2. : un DAO contient les requêtes SQL d'une table et ne contient jamais le code d'affichage HTML 
3. : Plusieurs DAO peuvent partager la même connexion, ils peuvent participer à une même transaction; on peut utiliser une autre base de données pour tester le DAO 
4. : Car le but est de proteger les informations de connexion à la base de données; on ne laisse pas les fichiers contenant des informations sensibles dans un dossier accessible publiquement
5. : Parce que getMessage() peut afficher des informations sensibles comme le nom de la base de données, la structure des tables, les détails sur la connexion..
6. : 0, car si le contact n'existe déja pas, aucun contact n'est supprimé 
7. :Elle consiste à séparer la requête SQL des valeurs fournies par l'utilisateur, cela protège contre les injections SQL 
8. Pour que les deux DAO utilisent la même transaction SQL