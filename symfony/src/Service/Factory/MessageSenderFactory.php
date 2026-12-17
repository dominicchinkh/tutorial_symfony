<?php

namespace App\Service\Factory;

use App\Service\Factory\MessageSender;

class MessageSenderFactory
{
    public static function createMessageSender(): MessageSender
    {
        $messageSender = new MessageSender();
        return $messageSender;
    }
}