<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use App\Greeting\GreetingGenerator;

return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    $services->set('acme_demo.greeting', GreetingGenerator::class)
        ->args([
            param('acme_demo.locale'),
            param('acme_demo.name'),
        ]);
};
