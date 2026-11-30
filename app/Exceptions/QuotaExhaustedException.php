<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

/**
 * An external API's quota for the period is spent: a call would only earn a 429 until it resets.
 */
class QuotaExhaustedException extends Exception {}
