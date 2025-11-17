<?php

declare(strict_types=1);

namespace BlackCat\Support\Executor;

use BlackCat\Support\Ticketing\TicketPlan;
use DateTimeImmutable;

final class SupportExecutor
{
    public function execute(TicketPlan $plan): array
    {
        $started = new DateTimeImmutable();
        $resolution = [
            'plan' => $plan->id(),
            'priority' => $plan->priority(),
            'started_at' => $started->format(DATE_ATOM),
            'steps' => [],
        ];

        foreach ($plan->routing() as $step => $handler) {
            $resolution['steps'][] = [
                'step' => $step,
                'handler' => $handler,
                'status' => 'queued',
            ];
        }

        $resolution['status'] = 'completed';

        return $resolution;
    }
}
