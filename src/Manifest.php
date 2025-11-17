<?php

declare(strict_types=1);

namespace BlackCat\Support;

/**
 * Auto-generated descriptor stub to anchor blackcat-support source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-support';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'Support & service desk tooling.',
            'integrations' => 'Ticketing/knowledge base integrated with governance and observability.',
            'status' => 'bootstrap',
        ];
    }
}
