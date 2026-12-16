<?php

namespace App\EventSubscriber;

use App\Enum\PullRequestState;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Workflow\Event\Event;
use Symfony\Component\Workflow\Event\LeaveEvent;

class WorkflowLoggerSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private LoggerInterface $logger,
    ) {
    }

    /**
     * Triggered by the "workflow.pull_request.leave.start" event, i.e. when a
     * pull request is about to leave the "start" place as a transition is applied.
     *
     * It fires after the transition has been allowed (guards passed) and before the
     * marking is updated, so the marking still holds the place being left.
     */
    public function onLeave(Event $event): void
    {
        $this->logger->alert(sprintf(
            'Logger Subscriber: Pull request (id: "%s") performed transition "%s" from "%s" to "%s"',
            $event->getSubject()->getId(),
            $event->getTransition()->getName(),
            implode(', ', array_keys($event->getMarking()->getPlaces())),
            implode(', ', $event->getTransition()?->getTos() ?? [])
        ));
    }

    public static function getSubscribedEvents(): array
    {
        // https://symfony.com/doc/current/workflow.html#using-events
        return [
            LeaveEvent::getName('pull_request', PullRequestState::Start->value) => 'onLeave',

            // if you prefer, you can write the event name manually like this:
            //   workflow.[workflow name].[event type].[transition or place name]
            
            // 'workflow.pull_request.leave.start' => 'onLeave',
        ];
    }
}
