<?php

namespace App\Domain\Repository;

interface RepositoryInterface
{
    public function save($entity): void;
    public function delete($entity): void;
}
