<?php

declare(strict_types=1);

namespace Dodopayments\WebhookEvents\WebhookPayload\Data;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-type CheckoutSessionBlockedShape = array{
 *   checkoutSessionID: string,
 *   message: string,
 *   payloadType: 'CheckoutSessionBlocked',
 *   domain?: string|null,
 * }
 */
final class CheckoutSessionBlocked implements BaseModel
{
    /** @use SdkModel<CheckoutSessionBlockedShape> */
    use SdkModel;

    /** @var 'CheckoutSessionBlocked' $payloadType */
    #[Required('payload_type')]
    public string $payloadType = 'CheckoutSessionBlocked';

    #[Required('checkout_session_id')]
    public string $checkoutSessionID;

    /**
     * The reason that the checkout cannot start a live payment.
     */
    #[Required]
    public string $message;

    /**
     * The origin host that the session has when Dodo Payments sends the webhook. When the host
     * of `return_url` is the reason, it is that host, and `message` tells this. Null when the
     * checkout has no host, or has a host of Dodo Payments, a host of a site for links (for
     * example `l.instagram.com`) or a private address. After the refusal, a page load from a
     * different site can set the host, if the session had no host or a host of Dodo Payments.
     */
    #[Optional(nullable: true)]
    public ?string $domain;

    /**
     * `new CheckoutSessionBlocked()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CheckoutSessionBlocked::with(checkoutSessionID: ..., message: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CheckoutSessionBlocked)->withCheckoutSessionID(...)->withMessage(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        string $checkoutSessionID,
        string $message,
        ?string $domain = null
    ): self {
        $self = new self;

        $self['checkoutSessionID'] = $checkoutSessionID;
        $self['message'] = $message;

        null !== $domain && $self['domain'] = $domain;

        return $self;
    }

    public function withCheckoutSessionID(string $checkoutSessionID): self
    {
        $self = clone $this;
        $self['checkoutSessionID'] = $checkoutSessionID;

        return $self;
    }

    /**
     * The reason that the checkout cannot start a live payment.
     */
    public function withMessage(string $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }

    /**
     * @param 'CheckoutSessionBlocked' $payloadType
     */
    public function withPayloadType(string $payloadType): self
    {
        $self = clone $this;
        $self['payloadType'] = $payloadType;

        return $self;
    }

    /**
     * The origin host that the session has when Dodo Payments sends the webhook. When the host
     * of `return_url` is the reason, it is that host, and `message` tells this. Null when the
     * checkout has no host, or has a host of Dodo Payments, a host of a site for links (for
     * example `l.instagram.com`) or a private address. After the refusal, a page load from a
     * different site can set the host, if the session had no host or a host of Dodo Payments.
     */
    public function withDomain(?string $domain): self
    {
        $self = clone $this;
        $self['domain'] = $domain;

        return $self;
    }
}
