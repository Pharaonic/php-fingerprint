<?php

declare(strict_types=1);

namespace Pharaonic\Fingerprint\Canonical;

/**
 * A date in a normalized tree: a UTC instant, or a local time with its timezone
 *
 * @internal
 */
final readonly class Date
{
    public function __construct(
        public string $time,
        public ?string $zone = null,
    ) {}
}
