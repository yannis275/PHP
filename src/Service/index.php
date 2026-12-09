<?php

require_once "../../vendor/autoload.php";
require_once __DIR__ .  "/../Facturation/Fonctions.php";

use Chapeaudent\Domain\Patient;
use Chapeaudent\Domain\RendezVous;
use Chapeaudent\Domain\Praticien;
use Chapeaudent\Domain\Secretaire;
use Chapeaudent\Domain\AssistanteDentaire;
use Chapeaudent\Domain\Employe;
use Chapeaudent\Domain\PatientTarif;
use Chapeaudent\Domain\PatientCMU;
use Chapeaudent\Domain\PatientPremium;
use Chapeaudent\Domain\Fauteuil;
use Chapeaudent\Domain\Radiographie;
use Chapeaudent\Domain\Ordinateur;


use Chapeaudent\Logger\FichierLogger;
use Chapeaudent\Logger\ConsoleLogger;
use Chapeaudent\Logger\SyslogLogger;


use Chapeaudent\Notification\EmailNotification;
use Chapeaudent\Notification\SmsNotification;
use Chapeaudent\Notification\PushNotification;

use Chapeaudent\Facturation\Consultation;
use Chapeaudent\Facturation\Detartrage;
use Chapeaudent\Facturation\SoinCarie;
use Chapeaudent\Facturation\Couronne;
use function Chapeaudent\Facturation\totalFacture;


function notifierTous(array $canaux, string $msg): void
{
    foreach ($canaux as $canal) {
        $canal->envoyer($msg);
    }
}

$alice = new Patient("Alice", "Dupont", "alice@gmail.com", "1994-06-15");
$bob = new Patient("Bob", "Martin", "bob@gmail.com", "1981-03-22");
$lea = new Patient("Léa", "Bernard", "lea@gmail.com", "2000-11-08");

$lambert = new Praticien("Lambert", "Marc", "marc.lambert@gmail.com", "Orthodontie");
$petit   = new Praticien("Petit", "Sophie", "sophie.petit@gmail.com", "Parodontie");

$employe = new Employe("Durand", "Paul", "paul@gmail.com");
$secretaire = new Secretaire("Martin", "Marie", "marie@gmail.com");
$assistante = new AssistanteDentaire("Leroy", "Julie", "julie@gmail.com");

$equipe = [
    $employe,
    $lambert,
    $secretaire,
    $assistante
];

$patientStandard = new PatientTarif("Dupont", "Alice");
$patientCMU = new PatientCMU("Martin", "Bob");
$patientPremium = new PatientPremium("Petit", "Léa");

$patients = [
    $patientStandard,
    $patientCMU,
    $patientPremium
];

$fauteuil1 = new Fauteuil("FAU-001", "2024-03-15", 5);
$fauteuil2 = new Fauteuil("FAU-002", "2023-06-20", 4);

$ordinateur1 = new Ordinateur("ORD-001", "2024-01-10", "Windows 11");
$ordinateur2 = new Ordinateur("ORD-002", "2023-09-05", "Windows 10");

$radiographie1 = new Radiographie(
    "RAD-001",
    "2025-02-12",
    "Carestream",
    "2026-02-12"
);

$equipements = [
    $fauteuil1,
    $fauteuil2,
    $ordinateur1,
    $ordinateur2,
    $radiographie1
];

$loggers = [
    new FichierLogger(),
    new ConsoleLogger(),
    new SyslogLogger()
];

$canaux = [
    new EmailNotification(),
    new SmsNotification(),
    new PushNotification()
];

echo "<h2>Notifications multicanales</h2>";
notifierTous($canaux, "RDV confirmé");


$actes = [
    new Consultation(),
    new Detartrage(),
    new SoinCarie(35.00),
    new Couronne()
];

$rdvs = [
    new RendezVous(new \DateTimeImmutable("2026-12-20 10:30"), 30, $alice, $lambert),
    new RendezVous(new \DateTimeImmutable("2026-12-22 14:00"), 45, $bob, $petit),
    new RendezVous(new \DateTimeImmutable("2026-12-23 09:00"), 30, $lea, $lambert),
    new RendezVous(new \DateTimeImmutable("2026-12-24 11:00"), 60, $alice, $petit),
];

$rdvs[0]->confirmer();
$rdvs[0]->reporter("2026-12-15 14:30");

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php
    echo "<pre>";
    echo $alice->getNomComplet();
    echo "<br>";
    echo $alice->getAge();
    echo "<br>";
    var_dump($alice->peutPrendreRendezVous());
    echo "<br>";
    echo "Alice a rendez_vous le " . $rdvs[0]->getDebut()->format('d/m/Y à H:i');
    echo "</pre>";


    foreach ($rdvs as $rdv) {
        echo $rdv->toHTML();
    }
    foreach ($equipe as $membre) {
        $membre->seConnecter();
    }

    echo "<pre>";

    foreach ($patients as $patient) {
        echo $patient->calculerResteACharge(50) . "<br>";
    }
    echo "<h2>Flotte du cabinet</h2>";

    foreach ($equipements as $equipement) {
        $equipement->afficherInfos();
        echo "<hr>";
    }

    echo "<h2>Journalisation des événements</h2>";
    foreach ($loggers as $logger) {
        $logger->log("Un rendez-vous à été créé");
    }

    echo "<h2>Facturation ChapeauDent</h2>";
    echo "Total de la facture : " . totalFacture($actes) . " €";
    ?>
</body>

</html>