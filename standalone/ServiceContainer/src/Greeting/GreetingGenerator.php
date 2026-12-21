<?php

declare(strict_types=1);

namespace App\Greeting;

final class GreetingGenerator
{
    public function __construct(
        private string $locale,
        private string $name,
    ) {
    }

    public function greet(): string
    {
        return match ($this->locale) {
            'es'    => sprintf('Hola, %s.', $this->name),
            default => sprintf('Hello, %s.', $this->name),
        };
    }
}
