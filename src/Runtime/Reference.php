<?php

declare(strict_types=1);

namespace Docker\API\Runtime;

/**
 * A JSON reference (`$ref`) found where a model was expected.
 *
 * The reference is kept as text and never loaded: the client does not read
 * files or make requests on behalf of a response.
 */
class Reference
{
    public function __construct(
        private readonly string $reference,
        private readonly string $origin,
    ) {
    }

    public function getReferenceUri(): string
    {
        return $this->reference;
    }

    public function getOriginUri(): string
    {
        return $this->origin;
    }
}
