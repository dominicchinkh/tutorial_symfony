<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Helper\TreeHelper;
use Symfony\Component\Console\Helper\TreeNode;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:tree', 
    description: 'Render a sample project tree'
)]
class Tree
{
    public function __invoke(SymfonyStyle $io): int
    {
        $root = TreeNode::fromValues([
            'src' => [
                'Command',
                'Controller' => [
                    'DefaultController.php',
                ],
                'Kernel.php',
            ],
            'templates' => [
                'base.html.twig',
            ],
        ]);

        TreeHelper::createTree($io, $root)->render();

        return 0;
    }
}