<?php

declare(strict_types=1);

namespace Chapeaudent\Contract;

trait SoftDeletable
{
    private ?\DateTimeImmutable $deletedAt = null;
    public function delete(): void
    {
        $this->deletedAt = new \DateTimeImmutable();
    }
}
