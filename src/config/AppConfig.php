<?php

declare(strict_types=1);

namespace App\Config;

/**
 * Finalny model metadanych aplikacji
 */
final class AppConfig
{
    public function __construct(
        public readonly string $name,
        public readonly string $version,
        public readonly string $baseUrl,
    ) {}
}
