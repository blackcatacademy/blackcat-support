<?php

declare(strict_types=1);

return [
    'storage_dir' => __DIR__ . '/../var',
    'plans' => [
        [
            'id' => 'sev1-default',
            'name' => 'SEV1 Escalation',
            'priority' => 'P0',
            'routing' => [
                'ack' => 'on-call L1',
                'engage' => 'on-call L2',
                'communicate' => 'incident-commander',
            ],
            'sla' => [
                'ack' => '5m',
                'engage' => '15m',
                'resolution' => '60m',
            ],
        ],
        [
            'id' => 'billing-ticket',
            'name' => 'Billing Ticket Workflow',
            'priority' => 'P2',
            'routing' => [
                'triage' => 'billing-support',
                'review' => 'finance-analyst',
            ],
            'sla' => [
                'resolution' => '24h',
            ],
        ],
    ],
    'knowledge_base' => [
        [
            'id' => 'kb-reset-password',
            'title' => 'Password reset troubleshooting',
            'content' => 'Check auth logs, verify email send, escalate to security if suspicious.',
            'tags' => ['auth', 'password'],
        ],
    ],
];
