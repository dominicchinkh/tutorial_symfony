<?php

namespace App\Listener;

use Psr\Log\LoggerInterface;
use Symfony\Component\Workflow\Attribute\AsTransitionListener;
use Symfony\Component\Workflow\Event\TransitionEvent;

class PullRequestWorkflowListener
{
    public function __construct(
        private LoggerInterface $logger,
    ) {
    }

    /**
     * Triggered by the "workflow.pull_request.transition.submit" event, i.e. while the 'submit'
     * transition is being applied on the 'pull_request' state machine, right after the subject
     * leaves its previous place and before it enters the new one (and before the marking is updated).
     *
     * The #[AsTransitionListener('pull_request', 'submit')] attribute registers this method as a
     * listener automatically, so no manual service tag or getSubscribedEvents() is needed.
     *
     * The event is dispatched by:
     * - WorkflowController: $pullRequestStateMachine->apply($pullRequest, 'submit', [...])
     *
     * It is NOT dispatched by can() / getEnabledTransitions() (those only fire the guard event),
     * nor when Workflow::DISABLE_TRANSITION_EVENT is passed in the context of apply().
     */
    
    #[AsTransitionListener('pull_request', 'submit')]
    public function onPullRequestTransition(TransitionEvent $event): void
    {
        $this->logger->alert(sprintf(
            'Listener: Pull request (id: "%s") performed transition "%s" from "%s" to "%s"',
            $event->getSubject()->getId(),
            $event->getTransition()->getName(),
            implode(', ', array_keys($event->getMarking()->getPlaces())),
            implode(', ', $event->getTransition()?->getTos() ?? [])
        ));
    }
}