<?php

namespace App\Validator\Workflow;

use Symfony\Component\Workflow\Definition;
use Symfony\Component\Workflow\Exception\InvalidDefinitionException;
use Symfony\Component\Workflow\Validator\DefinitionValidatorInterface;

/**
 * Validates the definition of the pull request workflow.
 *
 * Runs when the workflow definition is built, so a misconfigured workflow
 * fails early instead of at runtime. It is registered through the `definition_validators`
 * option in `config/packages/workflow.php`.
 */
final class PullRequestValidator implements DefinitionValidatorInterface
{
    /**
     * Ensures the workflow defines a `title` metadata entry.
     *
     * @param Definition $definition The workflow definition to check
     * @param string     $name       The workflow name, used in the error message
     *
     * @throws InvalidDefinitionException When the `title` metadata is missing or empty
     */
    public function validate(Definition $definition, string $name): void
    {
        // Workflow-level metadata is read from the definition's metadata store.
        if (!$definition->getMetadataStore()->getMetadata('title')) {
            throw new InvalidDefinitionException(sprintf('The workflow metadata title is missing in Workflow "%s".', $name));
        }
    }
}
