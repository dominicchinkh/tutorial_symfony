<?php

namespace App\Service\Locator;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

#[AsTaggedItem(index: 'credit_card')]
#[AutoconfigureTag('app.payment_handler')]
class CreditCardPayment implements Payment
{
    public function pay(int $amount): string
    {
        return 'Credit card payment: ' . $amount;
    }
}
