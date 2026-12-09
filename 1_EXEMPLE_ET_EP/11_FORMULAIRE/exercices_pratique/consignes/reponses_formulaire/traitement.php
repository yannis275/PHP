<?php
// === Partie 1 : Formulaires GET Basiques === 
// Formulaire de recherche
if (isset($_GET['q'])) {
   $recherche = $_GET['q'];

   $recherche = $_GET['q'] ?? '';
   if (empty($recherche)) {
      echo "Aucune recherche effectuée.";
   } else {
      echo "Vous avez recherché : " . $recherche;
   }
   // Formulaire de calcul
} elseif (isset($_GET['nombre'])) {
   // On recupere le nombre et l'opération depuis le foormulaire
   $nombre = $_GET['nombre'];
   $operation = $_GET['operation'];
   if ($operation === 'multiplier') {
      $resultat = $nombre * 2;
      echo "Le résultat de la multiplication par 2 est : " . $resultat;
   } else {
      $resultat = $nombre / 2;
      echo "Le résultat de la division par 2 est : " . $resultat;
   }
}

// Formulaire de contact 

if (isset($_POST['nom'])) {
   // On recupere les données du formulaire 
   $nom = $_POST['nom'];
   $email = $_POST['email'];
   if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
      echo "L'adresse email est valide.";
   } else {
      echo "L'adresse email n'est pas valide.";
   }

   $message = $_POST['message'];
   $biographie = $_POST['biographie'];

   // Protéger les données avant leur affichage
   $nom = htmlspecialchars($nom);
   $email = htmlspecialchars($email);
   $message = htmlspecialchars($message);
   // On supprime le HTML avec strip_tags pour éviter les injections de code malveillant
   $biographie = strip_tags($biographie);

   //On affiche les données du formulaire
   echo "Nom : " . $nom . "<br>";
   echo "Email : " . $email . "<br>";
   echo "Message : " . $message . "<br>";
   echo "Biographie : " . nl2br(htmlspecialchars($biographie)); // nl2br pour conserver les sauts de ligne dans la biographie
}


// Formulaire de profil
if (isset($_POST['pseudo']) && isset($_POST['age']) && isset($_POST['ville'])) {
   $pseudo = $_POST['pseudo'];
   $age = $_POST['age'];
   $ville = $_POST['ville'];
   // Vérifier si l'âge est un nombre compris entre 18 et 120
   if (is_numeric($age) && $age >= 18 && $age <= 120) {
      echo "Âge valide.";

      // Afficher le résumé du profil
      echo "<h2>Mon profil</h2>";
      echo "<div style='border: 1px solid black; padding: 10px;'>";
      echo "<p><strong>Pseudo :</strong> " . htmlspecialchars($pseudo) . "</p>";
      echo "<p><strong>Âge :</strong> " . htmlspecialchars($age) . " ans</p>";
      echo "<p><strong>Ville :</strong> " . htmlspecialchars($ville) . "</p>";
      echo "</div>";
      // On utilise htmlspecialchars pour éviter les problèmes de sécurité liés aux caractères spéciaux qui pourraient être interprétés comme du code HTML ou JavaScript
   } else {
      echo "Âge invalide. L'envoi est refusé.";
   }
}
// Formulaire d'inscription
if (isset($_POST['pseudo']) && isset($_POST['email']) && isset($_POST['password']) && isset($_POST['confirm_password']) && isset($_POST['date_naissance'])) {
   $pseudo = $_POST['pseudo'];
   $email = $_POST['email'];
   $password = $_POST['password'];
   $confirm_password = $_POST['confirm_password'];
$dateNaissance = new DateTime($_POST['date_naissance']);

$erreur = false;
   if (strlen($pseudo) < 5) { // On utilise strlen pour vérifier la longueur du pseudo
      $erreur = true;
      echo "Pseudo invalide. Le pseudo doit contenir au moins 5 caractères.";
   }
   if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { // On utilise filter_var pour valider l'email
      $erreur = true;
      echo "Email invalide. Veuillez entrer une adresse email valide.";
   }
   if ($password != $confirm_password) { // On compare les mots de passe
      $erreur = true;
      echo "Les mots de passe ne correspondent pas. Veuillez réessayer.";
   }
   
   $aujouirdhui = new DateTime();
   $age = $aujouirdhui->diff($dateNaissance)->y;
   if ($age < 18) {
      $erreur = true;
      echo "Vous devez avoir au moins 18 ans pour vous inscrire.";

   }
if ($erreur== false) {
   echo "<h2>Inscription réussie !</h2>";
   // Afficher le résumé de l'inscription
echo "<div style='border: 1px solid black; padding: 10px;'>";
echo "<p><strong>Pseudo :</strong> " . htmlspecialchars($pseudo) . "</p>";
echo "<p><strong>Email :</strong> " . htmlspecialchars($email) . "</p>";
echo "<p><strong>Âge :</strong> " . htmlspecialchars($age) . " ans</p>";
echo "</div>";
  } else {
   echo "<h2>Erreur lors de l'inscription. Veuillez corriger les erreurs ci-dessus.</h2>";
  }
}