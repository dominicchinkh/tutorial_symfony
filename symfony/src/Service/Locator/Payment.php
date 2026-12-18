<?php

namespace App\Service\Locator;

interface Payment
{
    public function pay(int $amount): string;
}
