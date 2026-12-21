<?php

declare(strict_types=1);

namespace App\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('acme_demo');

        $treeBuilder->getRootNode()
            ->children()
                ->enumNode('locale')->values(['en', 'es'])->defaultValue('en')->end()
                ->scalarNode('name')->defaultValue('World')->end()
                ->booleanNode('advanced')->defaultFalse()->end()
            ->end();

        return $treeBuilder;
    }
}
