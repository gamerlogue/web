<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

/**
 * An external site answered successfully, but not in the shape its lookup reads.
 */
class UnexpectedResponseException extends Exception {}
