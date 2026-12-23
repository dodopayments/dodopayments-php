<?php

declare(strict_types=1);

namespace Dodopayments\WebhookEvents\WebhookPayload\Data;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\Currency;
use Dodopayments\Payments\IntentStatus;
use Dodopayments\WebhookEvents\WebhookPayload\Data\CheckoutSession\BillingAddress;
use Dodopayments\WebhookEvents\WebhookPayload\Data\CheckoutSession\Origin;
use Dodopayments\WebhookEvents\WebhookPayload\Data\CheckoutSession\ProductCart;
use Dodopayments\WebhookEvents\WebhookPayload\Data\CheckoutSession\SessionType;
use Dodopayments\WebhookEvents\WebhookPayload\Data\CheckoutSession\Status;

/**
 * @phpstan-import-type BillingAddressShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\CheckoutSession\BillingAddress
 * @phpstan-import-type ProductCartShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\CheckoutSession\ProductCart
 *
 * @phpstan-type CheckoutSessionShape = array{
 *   billingAddress: BillingAddress|BillingAddressShape,
 *   checkoutSessionID: string,
 *   createdAt: \DateTimeInterface,
 *   discountCodes: list<string>,
 *   expiresAt: \DateTimeInterface,
 *   origin: Origin|value-of<Origin>,
 *   payloadType: 'CheckoutSession',
 *   productCart: list<ProductCart|ProductCartShape>,
 *   sessionType: SessionType|value-of<SessionType>,
 *   status: Status|value-of<Status>,
 *   updatedAt: \DateTimeInterface,
 *   billingCurrency?: null|Currency|value-of<Currency>,
 *   customerEmail?: string|null,
 *   customerID?: string|null,
 *   customerName?: string|null,
 *   metadata?: mixed,
 *   paymentID?: string|null,
 *   paymentStatus?: null|IntentStatus|value-of<IntentStatus>,
 * }
 */
final class CheckoutSession implements BaseModel
{
    /** @use SdkModel<CheckoutSessionShape> */
    use SdkModel;

    /** @var 'CheckoutSession' $payloadType */
    #[Required('payload_type')]
    public string $payloadType = 'CheckoutSession';

    #[Required('billing_address')]
    public BillingAddress $billingAddress;

    #[Required('checkout_session_id')]
    public string $checkoutSessionID;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /** @var list<string> $discountCodes */
    #[Required('discount_codes', list: 'string')]
    public array $discountCodes;

    #[Required('expires_at')]
    public \DateTimeInterface $expiresAt;

    /**
     * The source of a checkout session.
     *
     * @var value-of<Origin> $origin
     */
    #[Required(enum: Origin::class)]
    public string $origin;

    /** @var list<ProductCart> $productCart */
    #[Required('product_cart', list: ProductCart::class)]
    public array $productCart;

    /** @var value-of<SessionType> $sessionType */
    #[Required('session_type', enum: SessionType::class)]
    public string $sessionType;

    /**
     * The state of a checkout session for a webhook.
     *
     * @var value-of<Status> $status
     */
    #[Required(enum: Status::class)]
    public string $status;

    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /** @var value-of<Currency>|null $billingCurrency */
    #[Optional('billing_currency', enum: Currency::class, nullable: true)]
    public ?string $billingCurrency;

    /**
     * The email that the buyer entered, else the email that the merchant set.
     */
    #[Optional('customer_email', nullable: true)]
    public ?string $customerEmail;

    #[Optional('customer_id', nullable: true)]
    public ?string $customerID;

    /**
     * The name that the buyer entered, else the name that the merchant set.
     */
    #[Optional('customer_name', nullable: true)]
    public ?string $customerName;

    #[Optional]
    public mixed $metadata;

    /**
     * The payment that decides the outcome of the session: a succeeded payment, else the
     * newest attempt.
     */
    #[Optional('payment_id', nullable: true)]
    public ?string $paymentID;

    /** @var value-of<IntentStatus>|null $paymentStatus */
    #[Optional('payment_status', enum: IntentStatus::class, nullable: true)]
    public ?string $paymentStatus;

    /**
     * `new CheckoutSession()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CheckoutSession::with(
     *   billingAddress: ...,
     *   checkoutSessionID: ...,
     *   createdAt: ...,
     *   discountCodes: ...,
     *   expiresAt: ...,
     *   origin: ...,
     *   productCart: ...,
     *   sessionType: ...,
     *   status: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CheckoutSession)
     *   ->withBillingAddress(...)
     *   ->withCheckoutSessionID(...)
     *   ->withCreatedAt(...)
     *   ->withDiscountCodes(...)
     *   ->withExpiresAt(...)
     *   ->withOrigin(...)
     *   ->withProductCart(...)
     *   ->withSessionType(...)
     *   ->withStatus(...)
     *   ->withUpdatedAt(...)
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
     *
     * @param BillingAddress|BillingAddressShape $billingAddress
     * @param list<string> $discountCodes
     * @param Origin|value-of<Origin> $origin
     * @param list<ProductCart|ProductCartShape> $productCart
     * @param SessionType|value-of<SessionType> $sessionType
     * @param Status|value-of<Status> $status
     * @param Currency|value-of<Currency>|null $billingCurrency
     * @param IntentStatus|value-of<IntentStatus>|null $paymentStatus
     */
    public static function with(
        BillingAddress|array $billingAddress,
        string $checkoutSessionID,
        \DateTimeInterface $createdAt,
        array $discountCodes,
        \DateTimeInterface $expiresAt,
        Origin|string $origin,
        array $productCart,
        SessionType|string $sessionType,
        Status|string $status,
        \DateTimeInterface $updatedAt,
        Currency|string|null $billingCurrency = null,
        ?string $customerEmail = null,
        ?string $customerID = null,
        ?string $customerName = null,
        mixed $metadata = null,
        ?string $paymentID = null,
        IntentStatus|string|null $paymentStatus = null,
    ): self {
        $self = new self;

        $self['billingAddress'] = $billingAddress;
        $self['checkoutSessionID'] = $checkoutSessionID;
        $self['createdAt'] = $createdAt;
        $self['discountCodes'] = $discountCodes;
        $self['expiresAt'] = $expiresAt;
        $self['origin'] = $origin;
        $self['productCart'] = $productCart;
        $self['sessionType'] = $sessionType;
        $self['status'] = $status;
        $self['updatedAt'] = $updatedAt;

        null !== $billingCurrency && $self['billingCurrency'] = $billingCurrency;
        null !== $customerEmail && $self['customerEmail'] = $customerEmail;
        null !== $customerID && $self['customerID'] = $customerID;
        null !== $customerName && $self['customerName'] = $customerName;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $paymentID && $self['paymentID'] = $paymentID;
        null !== $paymentStatus && $self['paymentStatus'] = $paymentStatus;

        return $self;
    }

    /**
     * @param BillingAddress|BillingAddressShape $billingAddress
     */
    public function withBillingAddress(
        BillingAddress|array $billingAddress
    ): self {
        $self = clone $this;
        $self['billingAddress'] = $billingAddress;

        return $self;
    }

    public function withCheckoutSessionID(string $checkoutSessionID): self
    {
        $self = clone $this;
        $self['checkoutSessionID'] = $checkoutSessionID;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * @param list<string> $discountCodes
     */
    public function withDiscountCodes(array $discountCodes): self
    {
        $self = clone $this;
        $self['discountCodes'] = $discountCodes;

        return $self;
    }

    public function withExpiresAt(\DateTimeInterface $expiresAt): self
    {
        $self = clone $this;
        $self['expiresAt'] = $expiresAt;

        return $self;
    }

    /**
     * The source of a checkout session.
     *
     * @param Origin|value-of<Origin> $origin
     */
    public function withOrigin(Origin|string $origin): self
    {
        $self = clone $this;
        $self['origin'] = $origin;

        return $self;
    }

    /**
     * @param 'CheckoutSession' $payloadType
     */
    public function withPayloadType(string $payloadType): self
    {
        $self = clone $this;
        $self['payloadType'] = $payloadType;

        return $self;
    }

    /**
     * @param list<ProductCart|ProductCartShape> $productCart
     */
    public function withProductCart(array $productCart): self
    {
        $self = clone $this;
        $self['productCart'] = $productCart;

        return $self;
    }

    /**
     * @param SessionType|value-of<SessionType> $sessionType
     */
    public function withSessionType(SessionType|string $sessionType): self
    {
        $self = clone $this;
        $self['sessionType'] = $sessionType;

        return $self;
    }

    /**
     * The state of a checkout session for a webhook.
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * @param Currency|value-of<Currency>|null $billingCurrency
     */
    public function withBillingCurrency(
        Currency|string|null $billingCurrency
    ): self {
        $self = clone $this;
        $self['billingCurrency'] = $billingCurrency;

        return $self;
    }

    /**
     * The email that the buyer entered, else the email that the merchant set.
     */
    public function withCustomerEmail(?string $customerEmail): self
    {
        $self = clone $this;
        $self['customerEmail'] = $customerEmail;

        return $self;
    }

    public function withCustomerID(?string $customerID): self
    {
        $self = clone $this;
        $self['customerID'] = $customerID;

        return $self;
    }

    /**
     * The name that the buyer entered, else the name that the merchant set.
     */
    public function withCustomerName(?string $customerName): self
    {
        $self = clone $this;
        $self['customerName'] = $customerName;

        return $self;
    }

    public function withMetadata(mixed $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * The payment that decides the outcome of the session: a succeeded payment, else the
     * newest attempt.
     */
    public function withPaymentID(?string $paymentID): self
    {
        $self = clone $this;
        $self['paymentID'] = $paymentID;

        return $self;
    }

    /**
     * @param IntentStatus|value-of<IntentStatus>|null $paymentStatus
     */
    public function withPaymentStatus(
        IntentStatus|string|null $paymentStatus
    ): self {
        $self = clone $this;
        $self['paymentStatus'] = $paymentStatus;

        return $self;
    }
}
