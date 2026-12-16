<?php

namespace App\EventSubscriber;

use App\Entity\PullRequest;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Workflow\Event\GuardEvent;

class WorkflowGuardSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private LoggerInterface $logger,
    ) {
    }

    /**
     * Called by the workflow component when the 'workflow.pull_request.guard.submit' event is dispatched
     * (see getSubscribedEvents()). The guard event fires whenever the 'submit' transition is checked or
     * applied on the 'pull_request' state machine, e.g.:
     *
     * - WorkflowController: $pullRequestStateMachine->can($pullRequest, 'submit'),
     *   ->getEnabledTransitions() and ->apply($pullRequest, 'submit')
     * 
     * - templates/workflow/workflow.html.twig: workflow_can(pull_request, 'submit') and
     *   workflow_transitions(pull_request)
     */
    public function guardSubmit(GuardEvent $event): void
    {
        /** @var PullRequest $pullRequest */
        $pullRequest = $event->getSubject();
        $title = $pullRequest->getTitle();

        if (empty($title)) {
            $event->setBlocked(true, 'This pull request cannot be marked as tested because it has no title.');

            $this->logger->alert(sprintf(
                'Guard Subscriber: Pull request (id: "%s") performed transition "%s" from "%s" to "%s". %s Blocking the transition.',
                $event->getSubject()->getId(),
                $event->getTransition()->getName(),
                implode(', ', array_keys($event->getMarking()->getPlaces())),
                implode(', ', $event->getTransition()?->getTos() ?? []),
                $event->getMetadata('no_title_message', $event->getTransition()),
            ));
        }
    }

    public static function getSubscribedEvents(): array
    {
        // https://symfony.com/doc/current/workflow.html#using-events
        return [
            'workflow.pull_request.guard.submit' => ['guardSubmit'],
        ];
    }
}
