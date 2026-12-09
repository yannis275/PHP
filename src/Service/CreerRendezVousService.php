<?php

declare(strict_types=1);

namespace Chapeaudent\Service;

use Chapeaudent\Domain\RendezVousData;
use Chapeaudent\Contract\NotificationSender;
use Chapeaudent\Facturation\FactureGenerator;
use Chapeaudent\Repository\RendezVousRepository;

final class CreerRendezVousService
{
    public function __construct(
        private RendezVousRepository $repository,
        private NotificationSender $sender,
        private FactureGenerator $facture,
    ) {}
    public function execute(RendezVousData $data): void
    {
        $rdv = $this->repository->save($data);
        $this->sender->send($data->getEmail(), "RDV confirmé.");
        $this->facture->generer($rdv);
    }
}
