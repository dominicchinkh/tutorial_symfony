<?php

namespace App\Service\Expression;

interface MailerInterface
{
    /**
     * @return array<string, string>
     */
    public function describe(): array;
}
