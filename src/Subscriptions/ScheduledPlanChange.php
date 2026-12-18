<?php

declare(strict_types=1);

namespace Dodopayments\Subscriptions;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Subscriptions\ScheduledPlanChange\Addon;

/**
 * @phpstan-import-type AddonShape from \Dodopayments\Subscriptions\ScheduledPlanChange\Addon
 *
 * @phpstan-type ScheduledPlanChangeShape = array{
 *   id: string,
 *   addons: list<Addon|AddonShape>,
 *   createdAt: \DateTimeInterface,
 *   effectiveAt: \DateTimeInterface,
 *   paymentFrequencyCount: int,
 *   paymentFrequencyInterval: TimeInterval|value-of<TimeInterval>,
 *   productID: string,
 *   quantity: int,
 *   recurringPreTaxAmount: int,
 *   taxInclusive: bool,
 *   productDescription?: string|null,
 *   productName?: string|null,
 * }
 */
final class ScheduledPlanChange implements BaseModel
{
    /** @use SdkModel<ScheduledPlanChangeShape> */
    use SdkModel;

    /**
     * The scheduled plan change ID.
     */
    #[Required]
    public string $id;

    /**
     * Addons included in the scheduled change.
     *
     * @var list<Addon> $addons
     */
    #[Required(list: Addon::class)]
    public array $addons;

    /**
     * When this scheduled change was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * When the change will be applied.
     */
    #[Required('effective_at')]
    public \DateTimeInterface $effectiveAt;

    /**
     * The number of `payment_frequency_interval` units in one billing period of the new plan.
     */
    #[Required('payment_frequency_count')]
    public int $paymentFrequencyCount;

    /**
     * The time unit of one billing period of the new plan.
     *
     * @var value-of<TimeInterval> $paymentFrequencyInterval
     */
    #[Required('payment_frequency_interval', enum: TimeInterval::class)]
    public string $paymentFrequencyInterval;

    /**
     * The product ID the subscription will change to.
     */
    #[Required('product_id')]
    public string $productID;

    /**
     * Quantity for the new plan.
     */
    #[Required]
    public int $quantity;

    /**
     * The recurring amount of the new plan for one billing period, in the lowest denomination of
     * the subscription `currency`. It includes the quantity, the addons and the discounts at the
     * time of the schedule. It does not include usage charges. When `tax_inclusive` is true, this
     * amount includes the tax. Dodo Payments converts the amount again at the exchange rate on
     * `effective_at`. Thus the charged amount can be different.
     */
    #[Required('recurring_pre_tax_amount')]
    public int $recurringPreTaxAmount;

    /**
     * True when `recurring_pre_tax_amount` includes the tax.
     */
    #[Required('tax_inclusive')]
    public bool $taxInclusive;

    /**
     * Description of the product being changed to.
     */
    #[Optional('product_description', nullable: true)]
    public ?string $productDescription;

    /**
     * Name of the product being changed to.
     */
    #[Optional('product_name', nullable: true)]
    public ?string $productName;

    /**
     * `new ScheduledPlanChange()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ScheduledPlanChange::with(
     *   id: ...,
     *   addons: ...,
     *   createdAt: ...,
     *   effectiveAt: ...,
     *   paymentFrequencyCount: ...,
     *   paymentFrequencyInterval: ...,
     *   productID: ...,
     *   quantity: ...,
     *   recurringPreTaxAmount: ...,
     *   taxInclusive: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ScheduledPlanChange)
     *   ->withID(...)
     *   ->withAddons(...)
     *   ->withCreatedAt(...)
     *   ->withEffectiveAt(...)
     *   ->withPaymentFrequencyCount(...)
     *   ->withPaymentFrequencyInterval(...)
     *   ->withProductID(...)
     *   ->withQuantity(...)
     *   ->withRecurringPreTaxAmount(...)
     *   ->withTaxInclusive(...)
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
     * @param list<Addon|AddonShape> $addons
     * @param TimeInterval|value-of<TimeInterval> $paymentFrequencyInterval
     */
    public static function with(
        string $id,
        array $addons,
        \DateTimeInterface $createdAt,
        \DateTimeInterface $effectiveAt,
        int $paymentFrequencyCount,
        TimeInterval|string $paymentFrequencyInterval,
        string $productID,
        int $quantity,
        int $recurringPreTaxAmount,
        bool $taxInclusive,
        ?string $productDescription = null,
        ?string $productName = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['addons'] = $addons;
        $self['createdAt'] = $createdAt;
        $self['effectiveAt'] = $effectiveAt;
        $self['paymentFrequencyCount'] = $paymentFrequencyCount;
        $self['paymentFrequencyInterval'] = $paymentFrequencyInterval;
        $self['productID'] = $productID;
        $self['quantity'] = $quantity;
        $self['recurringPreTaxAmount'] = $recurringPreTaxAmount;
        $self['taxInclusive'] = $taxInclusive;

        null !== $productDescription && $self['productDescription'] = $productDescription;
        null !== $productName && $self['productName'] = $productName;

        return $self;
    }

    /**
     * The scheduled plan change ID.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Addons included in the scheduled change.
     *
     * @param list<Addon|AddonShape> $addons
     */
    public function withAddons(array $addons): self
    {
        $self = clone $this;
        $self['addons'] = $addons;

        return $self;
    }

    /**
     * When this scheduled change was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * When the change will be applied.
     */
    public function withEffectiveAt(\DateTimeInterface $effectiveAt): self
    {
        $self = clone $this;
        $self['effectiveAt'] = $effectiveAt;

        return $self;
    }

    /**
     * The number of `payment_frequency_interval` units in one billing period of the new plan.
     */
    public function withPaymentFrequencyCount(int $paymentFrequencyCount): self
    {
        $self = clone $this;
        $self['paymentFrequencyCount'] = $paymentFrequencyCount;

        return $self;
    }

    /**
     * The time unit of one billing period of the new plan.
     *
     * @param TimeInterval|value-of<TimeInterval> $paymentFrequencyInterval
     */
    public function withPaymentFrequencyInterval(
        TimeInterval|string $paymentFrequencyInterval
    ): self {
        $self = clone $this;
        $self['paymentFrequencyInterval'] = $paymentFrequencyInterval;

        return $self;
    }

    /**
     * The product ID the subscription will change to.
     */
    public function withProductID(string $productID): self
    {
        $self = clone $this;
        $self['productID'] = $productID;

        return $self;
    }

    /**
     * Quantity for the new plan.
     */
    public function withQuantity(int $quantity): self
    {
        $self = clone $this;
        $self['quantity'] = $quantity;

        return $self;
    }

    /**
     * The recurring amount of the new plan for one billing period, in the lowest denomination of
     * the subscription `currency`. It includes the quantity, the addons and the discounts at the
     * time of the schedule. It does not include usage charges. When `tax_inclusive` is true, this
     * amount includes the tax. Dodo Payments converts the amount again at the exchange rate on
     * `effective_at`. Thus the charged amount can be different.
     */
    public function withRecurringPreTaxAmount(int $recurringPreTaxAmount): self
    {
        $self = clone $this;
        $self['recurringPreTaxAmount'] = $recurringPreTaxAmount;

        return $self;
    }

    /**
     * True when `recurring_pre_tax_amount` includes the tax.
     */
    public function withTaxInclusive(bool $taxInclusive): self
    {
        $self = clone $this;
        $self['taxInclusive'] = $taxInclusive;

        return $self;
    }

    /**
     * Description of the product being changed to.
     */
    public function withProductDescription(?string $productDescription): self
    {
        $self = clone $this;
        $self['productDescription'] = $productDescription;

        return $self;
    }

    /**
     * Name of the product being changed to.
     */
    public function withProductName(?string $productName): self
    {
        $self = clone $this;
        $self['productName'] = $productName;

        return $self;
    }
}
