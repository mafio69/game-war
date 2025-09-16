<?php

namespace App\Domain\Service;

interface DomainEventInterface
{
    public function getOccurredOn(): \DateTimeImmutable;
}
