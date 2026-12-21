<?php

declare(strict_types=1);

namespace App\Greeting;

final class GreetingShouter
{
    public function __construct(
        private GreetingGenerator $greeting,
    ) {
    }

    public function shout(): string
    {
        return mb_strtoupper($this->greeting->greet());
    }
}
