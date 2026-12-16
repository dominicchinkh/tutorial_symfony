<?php

namespace App\DependencyInjection;

use Symfony\Component\DependencyInjection\EnvVarProcessorInterface;

/**
 * Custom env var processor providing the "lowercase" prefix, e.g. %env(lowercase:FOO)%.
 *
 * Used in:
 * - config/services.yaml: the `lower_cased_jwt_private_key` parameter,
 *   i.e. '%env(lowercase:JWT_PRIVATE_KEY_BASE64)%'.
 * 
 * - src/Controller/ConfigurationController.php: shown as a demo example of custom env var processors.
 * 
 */
class LowercaseEnvVarProcessor implements EnvVarProcessorInterface
{
    /**
     * @param string   $prefix The processor prefix used in the placeholder, e.g. "lowercase" in
     *                         %env(lowercase:APP_NAME)%.
     * @param string   $name   Everything after the prefix, e.g. "APP_NAME". With chained
     *                         processors (e.g. "lowercase:trim:FOO") this is "trim:FOO".
     * @param \Closure $getEnv Callback that resolves the value of $name, running any remaining
     *                         processors and env loaders. Call it with $name to get the value
     *                         to transform.
     */
    public function getEnv(string $prefix, string $name, \Closure $getEnv): string
    {
        $env = $getEnv($name);

        return strtolower($env);
    }

    public static function getProvidedTypes(): array
    {
        return [
            'lowercase' => 'string',
        ];
    }
}
