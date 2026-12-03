<?php 

/* === Thématique 4 : Vérifications === */

function validerEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false; 
}
// Utilisation de filter_var pour verifier le format de l'email, 
// FILTER_VALIDATE_EMAIL verifie une adresse mail 
// != false permet de retourner true si l'email est valide et false sinon 

function motDePasseSecurise($motDePasse)
{
   return strlen($motDePasse) >= 8; // strlen() retourne la longueur d'une chaîne de caractères,  on vérifie si le mot de passe fait au moins 8 caractères
}

function dateFuture($date)
{
  return strtotime($date) > time(); 
}
  // strtotime() tranforme la date en valeur comparable
  // time() recupere la date et l'heure actuelle, on compare les deux pour savoir si la date est dans le futur avec >