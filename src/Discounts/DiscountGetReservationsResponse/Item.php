<?php

declare(strict_types=1);

namespace Dodopayments\Discounts\DiscountGetReservationsResponse;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Payments\IntentStatus;

/**
 * One open reservation and the first subscription of its payment, if any.
 *
 * @phpstan-type ItemShape = array{
 *   createdAt: \DateTimeInterface,
 *   customerID: string,
 *   expiresAt: \DateTimeInterface,
 *   paymentID: string,
 *   paymentStatus?: null|IntentStatus|value-of<IntentStatus>,
 *   subscriptionID?: string|null,
 * }
 */
final class Item implements BaseModel
{
    /** @use SdkModel<ItemShape> */
    use SdkModel;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    #[Required('customer_id')]
    public string $customerID;

    /**
     * The hold ends at this time if the payment is still open.
     */
    #[Required('expires_at')]
    public \DateTimeInterface $expiresAt;

    /**
     * The payment that holds the use. Cancel it to free the use.
     */
    #[Required('payment_id')]
    public string $paymentID;

    /**
     * The status of the payment. `null` before the provider call.
     *
     * @var value-of<IntentStatus>|null $paymentStatus
     */
    #[Optional('payment_status', enum: IntentStatus::class, nullable: true)]
    public ?string $paymentStatus;

    /**
     * The subscription that has this payment as its first payment. Cancel the subscription
     * to free the use.
     */
    #[Optional('subscription_id', nullable: true)]
    public ?string $subscriptionID;

    /**
     * `new Item()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Item::with(createdAt: ..., customerID: ..., expiresAt: ..., paymentID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Item)
     *   ->withCreatedAt(...)
     *   ->withCustomerID(...)
     *   ->withExpiresAt(...)
     *   ->withPaymentID(...)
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
     * @param IntentStatus|value-of<IntentStatus>|null $paymentStatus
     */
    public static function with(
        \DateTimeInterface $createdAt,
        string $customerID,
        \DateTimeInterface $expiresAt,
        string $paymentID,
        IntentStatus|string|null $paymentStatus = null,
        ?string $subscriptionID = null,
    ): self {
        $self = new self;

        $self['createdAt'] = $createdAt;
        $self['customerID'] = $customerID;
        $self['expiresAt'] = $expiresAt;
        $self['paymentID'] = $paymentID;

        null !== $paymentStatus && $self['paymentStatus'] = $paymentStatus;
        null !== $subscriptionID && $self['subscriptionID'] = $subscriptionID;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    public function withCustomerID(string $customerID): self
    {
        $self = clone $this;
        $self['customerID'] = $customerID;

        return $self;
    }

    /**
     * The hold ends at this time if the payment is still open.
     */
    public function withExpiresAt(\DateTimeInterface $expiresAt): self
    {
        $self = clone $this;
        $self['expiresAt'] = $expiresAt;

        return $self;
    }

    /**
     * The payment that holds the use. Cancel it to free the use.
     */
    public function withPaymentID(string $paymentID): self
    {
        $self = clone $this;
        $self['paymentID'] = $paymentID;

        return $self;
    }

    /**
     * The status of the payment. `null` before the provider call.
     *
     * @param IntentStatus|value-of<IntentStatus>|null $paymentStatus
     */
    public function withPaymentStatus(
        IntentStatus|string|null $paymentStatus
    ): self {
        $self = clone $this;
        $self['paymentStatus'] = $paymentStatus;

        return $self;
    }

    /**
     * The subscription that has this payment as its first payment. Cancel the subscription
     * to free the use.
     */
    public function withSubscriptionID(?string $subscriptionID): self
    {
        $self = clone $this;
        $self['subscriptionID'] = $subscriptionID;

        return $self;
    }
}
