<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

require_once __DIR__.'/vendor/autoload.php';
require_once __DIR__.'/TextFormatter.php';
require_once __DIR__.'/MessageGenerator.php';

use App\Formatter\TextFormatter;
use App\Service\MessageGenerator;

return App::config([
    // 'parameters' => [
    //     'app.locale' => 'es',
    // ],
    // 'services' => [
    //     'app.text_formatter' => [
    //         'class' => TextFormatter::class,
    //     ],
    //     'app.message_generator' => [
    //         'class' => MessageGenerator::class,
    //         'arguments' => [service('app.text_formatter')],
    //     ],
    // ],
]);
