<?php

namespace App\Infrastructure\AI;

interface AIProviderInterface
{
    public function generateResponse(string $prompt): string;
    public function isAvailable(): bool;
}
