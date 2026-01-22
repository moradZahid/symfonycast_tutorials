<?php

namespace App\EventListener;

use Symfony\Component\Workflow\Attribute\AsCompletedListener;
use Symfony\Component\Workflow\Event\CompletedEvent;

class StarshipStatusWorkflowEventListener
{
    #[AsCompletedListener(workflow: 'starship_status', transition: 'check_in')]
    public function onCompleted(CompletedEvent $event): void
    {
        $ship = $event->getSubject();
        $ship->setArrivedAt(new \DateTimeImmutable('now'));
    }
}