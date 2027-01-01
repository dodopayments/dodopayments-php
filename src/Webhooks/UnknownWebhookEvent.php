<?php

declare(strict_types=1);

namespace Dodopayments\Webhooks;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * A webhook event of a type that this version of the library does not know.
 *
 * Read the other fields of the payload with the array syntax, for example `$event['data']`.
 *
 * @phpstan-type UnknownWebhookEventShape = array<string,mixed>
 */
final class UnknownWebhookEvent implements BaseModel
{
    /** @use SdkModel<UnknownWebhookEventShape> */
    use SdkModel;

    /** The event type. */
    #[Optional]
    public ?string $type = null;

    /** The business identifier. */
    #[Optional('business_id')]
    public ?string $businessID = null;

    /** The timestamp of when the event occurred. */
    #[Optional]
    public ?\DateTimeInterface $timestamp = null;

    public function __construct()
    {
        $this->initialize();
    }
}
