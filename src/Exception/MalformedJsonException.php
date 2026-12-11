<?php

declare(strict_types=1);

namespace Docker\API\Exception;

/**
 * Thrown when a response body sent as JSON cannot be decoded. The previous
 * exception is the \JsonException with the details.
 */
class MalformedJsonException extends \RuntimeException implements ApiException
{
}
