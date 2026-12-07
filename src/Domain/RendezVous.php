<?php

declare(strict_types=1);
require_once __DIR__ . '/Patient.php';
require_once __DIR__ . '/Praticien.php';
require_once __DIR__ . '/Cabinet.php';

class RendezVous
{
    public function __construct(
        public string $date,
        public int $duree,
        public Patient $patient,
        public Praticien $praticien,

    ) {}
}

$rdv1 = new RendezVous("2026-05-20 10:30", 30, $alice, $lambert);
$rdv2 = new RendezVous("2026-05-21 14:00", 45, $bob, $petit);
$rdv3 = new RendezVous("2026-05-22 09:00", 30, $lea, $lambert);
$rdv4 = new RendezVous("2026-05-23 11:00", 60, $alice, $petit);

echo "[" . $rdv1->date . "] " . $rdv1->patient->prenom . " " . $rdv1->patient->nom . " avec Dr " . $rdv1->praticien->nom . "<br>";
echo "[" . $rdv2->date . "] " . $rdv2->patient->prenom . " " . $rdv2->patient->nom . " avec Dr " . $rdv2->praticien->nom . "<br>";
echo "[" . $rdv3->date . "] " . $rdv3->patient->prenom . " " . $rdv3->patient->nom . " avec Dr " . $rdv3->praticien->nom . "<br>";
echo "[" . $rdv4->date . "] " . $rdv4->patient->prenom . " " . $rdv4->patient->nom . " avec Dr " . $rdv4->praticien->nom . "<br>";
