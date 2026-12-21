<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use App\Greeting\GreetingShouter;

return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    $services->set('acme_demo.shouter', GreetingShouter::class)
        ->args([
            service('acme_demo.greeting'),
        ]);
};
