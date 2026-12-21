<?php

declare(strict_types=1);

require_once __DIR__.'/vendor/autoload.php';

use App\DependencyInjection\AcmeDemoExtension;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

$container = new ContainerBuilder();

$extension = new AcmeDemoExtension();

// Register the extension in the container
$container->registerExtension($extension);

$loader = new YamlFileLoader($container, new FileLocator(__DIR__.'/config'));
$loader->load('config.yaml');

// Extensions run during compile(), after every config file has been loaded.
$container->compile();

$greeting = $container->get('acme_demo.greeting');
echo $greeting->greet(), PHP_EOL;

if ($container->has('acme_demo.shouter')) {
    echo $container->get('acme_demo.shouter')->shout(), PHP_EOL;
}
