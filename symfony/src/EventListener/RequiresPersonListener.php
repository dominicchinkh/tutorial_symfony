<?php

namespace App\EventListener;

use App\Attribute\RequiresPerson;
use App\Service\PersonProvider;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Same mechanism as #[IsGranted]: a kernel.controller listener that looks for
 * an attribute on the controller and can replace the controller before it runs.
 */
#[AsEventListener(event: KernelEvents::CONTROLLER)]
class RequiresPersonListener
{
    public function __construct(
        private readonly PersonProvider $personProvider,
    ) {
    }

    public function __invoke(ControllerEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        // getAttributes() merges class-level and method-level attributes and
        // also works for invokable controllers, so no manual reflection needed.
        if ($event->getAttributes(RequiresPerson::class) === []) {
            return;
        }

        $request = $event->getRequest();
        $person  = $this->personProvider->find($request->query->getString('person'));

        if ($person === null) {
            // Short-circuit: the original action is never called.
            $event->setController(
                static fn (): Response => new JsonResponse(
                    ['error' => 'A valid "person" query parameter is required (try alice or bob).'],
                    Response::HTTP_FORBIDDEN,
                )
            );

            return;
        }

        // Argument resolution runs after this event; Symfony's built-in
        // RequestAttributeValueResolver injects it into any action argument
        // named $person, so a custom PersonResolver is not required.
        $request->attributes->set('person', $person);
    }
}
