<?php

declare(strict_types=1);

namespace Pharaonic\Fingerprint\Exceptions;

use Pharaonic\Fingerprint\Contracts\FingerprintException as FingerprintExceptionContract;

/**
 * The original name of Contracts\FingerprintException, kept so existing catch blocks keep working.
 *
 * Every exception this package throws implements both names.
 */
interface FingerprintException extends FingerprintExceptionContract
{
}
