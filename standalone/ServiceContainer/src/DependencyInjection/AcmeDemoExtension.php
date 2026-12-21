<?php

declare(strict_types=1);

namespace App\DependencyInjection;

use Symfony\Component\Config\Definition\Processor;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

final class AcmeDemoExtension implements ExtensionInterface, PrependExtensionInterface, CompilerPassInterface
{
    public function getAlias(): string
    {
        return 'acme_demo';
    }

    // An extension can prepend the configuration of any other extension before the 
    // load() method is called

    public function prepend(ContainerBuilder $container): void
    {
        // Defaults are prepended, so values in config/config.yaml still win.
        $container->prependExtensionConfig($this->getAlias(), [
            'locale' => 'en',
            'name' => 'World',
            'advanced' => false,
        ]);
    }

    // This is where you load configuration files and manipulate the service definitions
    public function load(array $configs, ContainerBuilder $container): void
    {
        $processor = new Processor();
        $config = $processor->processConfiguration(new Configuration(), $configs);

        $container->setParameter('acme_demo.locale', $config['locale']);
        $container->setParameter('acme_demo.name', $config['name']);

        $loader = new PhpFileLoader(
            $container,
            new FileLocator(__DIR__.'/../../resources/config')
        );
        $loader->load('services.php');

        if ($config['advanced']) {
            $loader->load('advanced.php');
        }
    }

    // The load() method of an extension can't modify the services of other extensions, 
    // because each extension works on its own fresh container. To do that you need a 
    // compiler pass, which runs after all the extensions are loaded and works with the 
    // full container

    // Instead of creating a separate compiler pass class, the extension itself can act 
    // as one: implement CompilerPassInterface and its process() method will be called 
    // during the compilation

    public function process(ContainerBuilder $container): void
    {
        // load() works on a fresh container, so this compiler pass is where
        // the extension can change definitions on the merged container.

        if ($container->hasDefinition('acme_demo.greeting')) {
            $container->getDefinition('acme_demo.greeting')->setPublic(true);
        }

        if ($container->hasDefinition('acme_demo.shouter')) {
            $container->getDefinition('acme_demo.shouter')->setPublic(true);
        }
    }
}
