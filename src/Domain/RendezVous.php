<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;

class RendezVous
{
    public function __construct(
        private \DateTimeImmutable $debut,
        private int $dureeMinutes,
        private Patient $patient,
        public Praticien $praticien,

    ) {
        if ($dureeMinutes < 15 || $dureeMinutes > 240) {
            throw new \InvalidArgumentException("La durée doit être comprise entre 15 et 240 minutes");
        }
        $maintenant = new \DateTimeImmutable();
        if ($this->debut < $maintenant) {
            throw new \InvalidArgumentException("Un rendez-vous ne peut pas être dans le passé");
        }
    }

    public function getDebut(): \DateTimeImmutable
    {
        return $this->debut;
    }

    public function toHTML(): string
    {
        return "<div><span>{$this->debut->format('d/m/Y H:i')}</span><p>{$this->patient->getNomComplet()} avec <strong>{$this->praticien->getNom()}</strong></strong><p></div>";
    }

    private bool $confirme = false;
    public function confirmer(): void
    {
        $this->confirme = true;
    }

    public function reporter(string $nouvelleDateHeure): void
    {
        if (!$this->confirme) {
            throw new \LogicException("Impossible de reporter un rendez-vous non confirmé.");
        }
        $nouvelleDate = new \DateTimeImmutable($nouvelleDateHeure);
        $maintenant = new \DateTimeImmutable();
        if ($nouvelleDate < $maintenant) {
            throw new \InvalidArgumentException("La nouvelle date ne peut pas être dans le passé");
        }
        $this->debut = $nouvelleDate;
    }

    public function chevauche(RendezVous $autre): bool
    {
        $fin = $this->debut->modify("+{$this->dureeMinutes} minutes");
        $finAutre = $autre->debut->modify("+{$autre->dureeMinutes} minutes");
        return $this->debut < $finAutre && $autre->debut < $fin;
    }
}
