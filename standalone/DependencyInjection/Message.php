<?php

require_once __DIR__.'/vendor/autoload.php';
require_once __DIR__.'/TextFormatter.php';
require_once __DIR__.'/MessageGenerator.php';

use App\Formatter\TextFormatter;
use App\Service\MessageGenerator;
use Symfony\Component\Config\ConfigCache;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;
use Symfony\Component\DependencyInjection\Dumper\PhpDumper;
use Symfony\Component\DependencyInjection\Reference;

$container = new ContainerBuilder();

// loading a YAML config file (this requires to also install the Yaml
// component: composer require symfony/yaml)
$loader = new YamlFileLoader($container, new FileLocator(__DIR__));
$loader->load('services.yaml');

// loading a PHP config file
$loader = new PhpFileLoader($container, new FileLocator(__DIR__));
$loader->load('services.php');

$container->setParameter('app.locale', 'es');

// You can also work with parameters directly
// (parameter names are case-sensitive)
$container->hasParameter('app.locale');
$container->getParameter('app.locale');

// Register the formatter service
$container->register('app.text_formatter', TextFormatter::class);

// Register the message generator and tell the container to inject the
// formatter service as the first constructor argument; the Reference class
// makes the container inject a service instead of the given string
$container->register('app.message_generator', MessageGenerator::class)

          // Services are private by default. A private service is only available as a 
          // dependency of another service. If app.message_generator was private, compile()
          // removes it from the container and $container->get() could no longer find it
          ->setPublic(true)

          ->addArgument(new Reference('app.text_formatter'))

          // The %...% syntax tells the container to inject the parameter value
          ->addArgument('%app.locale%')

          // Tells the container to automatically execute a setter method after creating
          // the MessageGenerator object
          ->addMethodCall('setLogger', [new Reference('app.text_formatter')]);

// Before using the container, call the compile() method to resolve parameters, optimize
// the service definitions and check their correctness
$container->compile();

// Cache the compiled container in var/cache/ by dumping the compiled container to a PHP 
// file with the PhpDumper class
$file = __DIR__.'/cache/container.php';

// Use the ConfigCache class from the Config component to rebuild the cached container 
// automatically
$containerConfigCache = new ConfigCache($file, debug: true);

if (!$containerConfigCache->isFresh()) {
    $dumper = new PhpDumper($container);

    $containerConfigCache->write(

        // ProjectServiceContainer is the default name of the dumped container class; 
        // you can change it with the class option of the dump() method
        $dumper->dump(['class' => 'ProjectServiceContainer']),
        
        $container->getResources()
    );
}

// Ask the container for the service: it creates the formatter, then the
// generator and finally injects the former into the latter
$messageGenerator = $container->get('app.message_generator');
$message = $messageGenerator->getHappyMessage();

echo $message;

// By default, when you try to get a service that doesn't exist, you see an exception. 
// You can override this behavior by passing a second argument to the get() method
$messageGenerator = $container->get('logger', ContainerInterface::NULL_ON_INVALID_REFERENCE);
