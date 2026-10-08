<?php

namespace App\Service;

use App\Formatter\TextFormatter;

class MessageGenerator
{
    public function __construct(
        private TextFormatter $formatter,
        private string $locale,
    ) {
    }

    public function setLogger(TextFormatter $logger): void
    {
        print("Logger was called" . PHP_EOL);
    }

    public function getHappyMessage(): string
    {
        $messages = [
            'en' => [
                'You did it! You updated the system! Amazing!',
                'That was one of the coolest updates I\'ve seen all day!',
                'Great work! Keep going!',
            ],
            'es' => [
                '¡Lo lograste! ¡Actualizaste el sistema! ¡Increíble!',
                '¡Esa fue una de las actualizaciones más geniales que he visto hoy!',
                '¡Buen trabajo! ¡Sigue así!',
            ],
        ];

        $localeMessages = $messages[$this->locale] ?? $messages['en'];
        return $this->formatter->format($localeMessages[array_rand($localeMessages)] . PHP_EOL);
    }
}
