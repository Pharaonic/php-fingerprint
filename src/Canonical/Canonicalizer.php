<?php

declare(strict_types=1);

namespace Pharaonic\Fingerprint\Canonical;

use Pharaonic\Fingerprint\Rules\RuleSet;

/**
 * Produces the canonical document of a value: normalize, then encode
 *
 * @internal
 */
final class Canonicalizer
{
    public const DEFAULT_MAX_DEPTH = 512;

    private RuleSet $rules;

    public function __construct(
        private ?string $namespace = null,
        ?RuleSet $rules = null,
        private int $maxDepth = self::DEFAULT_MAX_DEPTH,
    ) {
        $this->rules = $rules ?? new RuleSet();
    }

    public function canonicalize(mixed $value): string
    {
        return $this->document($this->normalize($value));
    }

    /**
     * The normalized tree of a value
     */
    public function normalize(mixed $value): mixed
    {
        return (new Normalizer($this->rules, $this->maxDepth))->normalize($value);
    }

    /**
     * The canonical document of a normalized tree
     */
    public function document(mixed $tree): string
    {
        return Encoder::document($this->namespace, Encoder::encode($tree));
    }

    /**
     * Keys are exactly 0..n-1 in order (array_is_list() only exists from PHP 8.1)
     *
     * @param array<mixed> $value
     */
    public static function isList(array $value): bool
    {
        $expected = 0;

        foreach ($value as $key => $_) {
            if ($key !== $expected++) {
                return false;
            }
        }

        return true;
    }
}
