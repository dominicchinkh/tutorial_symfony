<?php

namespace App\Service\Locator;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

#[AsTaggedItem(index: 'paypal')]
#[AutoconfigureTag('app.payment_handler')]
class PaypalPayment implements Payment
{
    public function pay(int $amount): string
    {
        return 'Paypal payment: ' . $amount;
    }
}
