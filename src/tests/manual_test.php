<?php 

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use Chapeaudent\Domain\{Patient, Praticien, RendezVousData};
use Chapeaudent\Service\CreerRendezVousService;
use Chapeaudent\Repository\FakeRepository;
use Chapeaudent\Notification\FakeSender;
use Chapeaudent\Facturation\FakeFactureGenerator;

$alice = new Patient("Alice", "Dupont", "alice@gmail.com", "1994-06-15");
$lambert = new Praticien("Lambert", "Marc", "marc.lambert@gmail.com", "Orthodontie");

$data = new RendezVousData(new \DateTimeImmutable("2026-05-20 10:30"),
30,
$alice,
$lambert
);

$service = new CreerRendezVousService(
    new FakeRepository(),
    new FakeSender(),
    new FakeFactureGenerator()
    );
$service->execute($data);

