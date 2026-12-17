<?php

namespace App\Service\Decorator;

use App\Service\Expression\MailerInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireDecorated;

class RateLimittingMailerLogger implements MailerInterface
{
    public function __construct(
        #[AutowireDecorated] private MailerInterface $inner,
    ) {
    }

    public function describe(): array
    {
        return $this->inner->describe() + ['decorated_by' => self::class];
    }
}
