<?php

namespace App\Attribute;

/**
 * Marker attribute, like #[IsGranted]: it carries no logic itself.
 *
 * App\EventListener\RequiresPersonListener reads it on the kernel.controller
 * event, before the action runs, and either injects the resolved Person into
 * the request attributes or short-circuits the request with a 403 response.
 *
 * It can be placed on a controller class (every action is protected) or on a
 * single action method.
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_METHOD)]
final class RequiresPerson
{
}
