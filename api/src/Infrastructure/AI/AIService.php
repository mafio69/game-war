<?php

namespace App\Infrastructure\AI;

class AIService
{
    private array $providers = [];

    public function addProvider(AIProviderInterface $provider): void
    {
        $this->providers[] = $provider;
    }

    public function generateResponse(string $prompt): ?string
    {
        foreach ($this->providers as $provider) {
            if ($provider->isAvailable()) {
                return $provider->generateResponse($prompt);
            }
        }

        return null;
    }
}
