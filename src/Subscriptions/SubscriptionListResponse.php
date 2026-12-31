<?php

declare(strict_types=1);

namespace Dodopayments\Subscriptions;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Invoices\CollectionMethod;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\MetadataItem;
use Dodopayments\Payments\BillingAddress;
use Dodopayments\Payments\CustomerLimitedDetails;
use Dodopayments\Subscriptions\SubscriptionListResponse\BillingMode;
use Dodopayments\Subscriptions\SubscriptionListResponse\Discount;

/**
 * Response struct representing subscription details.
 *
 * @phpstan-import-type MetadataItemVariants from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type BillingAddressShape from \Dodopayments\Payments\BillingAddress
 * @phpstan-import-type CustomerLimitedDetailsShape from \Dodopayments\Payments\CustomerLimitedDetails
 * @phpstan-import-type DiscountShape from \Dodopayments\Subscriptions\SubscriptionListResponse\Discount
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type SubscriptionCancelledByShape from \Dodopayments\Subscriptions\SubscriptionCancelledBy
 * @phpstan-import-type ScheduledPlanChangeShape from \Dodopayments\Subscriptions\ScheduledPlanChange
 *
 * @phpstan-type SubscriptionListResponseShape = array{
 *   billing: BillingAddress|BillingAddressShape,
 *   billingMode: BillingMode|value-of<BillingMode>,
 *   cancelAtNextBillingDate: bool,
 *   createdAt: \DateTimeInterface,
 *   currency: Currency|value-of<Currency>,
 *   customer: CustomerLimitedDetails|CustomerLimitedDetailsShape,
 *   discounts: list<Discount|DiscountShape>,
 *   hasPaymentMethod: bool,
 *   metadata: array<string,MetadataItemShape>,
 *   nextBillingDate: \DateTimeInterface,
 *   onDemand: bool,
 *   pauseAtNextBillingDate: bool,
 *   paymentFrequencyCount: int,
 *   paymentFrequencyInterval: TimeInterval|value-of<TimeInterval>,
 *   previousBillingDate: \DateTimeInterface,
 *   productID: string,
 *   quantity: int,
 *   recurringPreTaxAmount: int,
 *   status: SubscriptionStatus|value-of<SubscriptionStatus>,
 *   subscriptionID: string,
 *   subscriptionPeriodCount: int,
 *   subscriptionPeriodInterval: TimeInterval|value-of<TimeInterval>,
 *   taxInclusive: bool,
 *   trialPeriodDays: int,
 *   trialType: TrialType|value-of<TrialType>,
 *   cancelledAt?: \DateTimeInterface|null,
 *   cancelledBy?: null|SubscriptionCancelledBy|SubscriptionCancelledByShape,
 *   collectionMethod?: null|CollectionMethod|value-of<CollectionMethod>,
 *   customerBusinessName?: string|null,
 *   discountCyclesRemaining?: int|null,
 *   discountID?: string|null,
 *   pausedAt?: \DateTimeInterface|null,
 *   paymentMethodID?: string|null,
 *   paymentTermsDays?: int|null,
 *   productName?: string|null,
 *   resumesAt?: \DateTimeInterface|null,
 *   scheduledChange?: null|ScheduledPlanChange|ScheduledPlanChangeShape,
 *   taxID?: string|null,
 *   trialAmount?: int|null,
 *   trialEnd?: \DateTimeInterface|null,
 *   trialStart?: \DateTimeInterface|null,
 *   usageThresholdAmount?: int|null,
 *   usageThresholdFailureAction?: null|UsageThresholdFailureAction|value-of<UsageThresholdFailureAction>,
 * }
 */
final class SubscriptionListResponse implements BaseModel
{
    /** @use SdkModel<SubscriptionListResponseShape> */
    use SdkModel;

    /**
     * Billing address details for payments.
     */
    #[Required]
    public BillingAddress $billing;

    /**
     * `invoice_led` when invoices bill the subscription. `normal` otherwise.
     *
     * @var value-of<BillingMode> $billingMode
     */
    #[Required('billing_mode', enum: BillingMode::class)]
    public string $billingMode;

    /**
     * Indicates if the subscription will cancel at the next billing date.
     */
    #[Required('cancel_at_next_billing_date')]
    public bool $cancelAtNextBillingDate;

    /**
     * Timestamp when the subscription was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Currency used for the subscription payments.
     *
     * @var value-of<Currency> $currency
     */
    #[Required(enum: Currency::class)]
    public string $currency;

    /**
     * Customer details associated with the subscription.
     */
    #[Required]
    public CustomerLimitedDetails $customer;

    /**
     * All stacked discounts applied, in order of application.
     *
     * @var list<Discount> $discounts
     */
    #[Required(list: Discount::class)]
    public array $discounts;

    /**
     * Whether a payment method is on file. False while a card-optional
     * subscription waits for the customer to add one.
     */
    #[Required('has_payment_method')]
    public bool $hasPaymentMethod;

    /**
     * Additional custom data associated with the subscription.
     *
     * @var array<string,MetadataItemVariants> $metadata
     */
    #[Required(map: MetadataItem::class)]
    public array $metadata;

    /**
     * Timestamp of the next scheduled billing. Indicates the end of current billing period.
     */
    #[Required('next_billing_date')]
    public \DateTimeInterface $nextBillingDate;

    /**
     * Wether the subscription is on-demand or not.
     */
    #[Required('on_demand')]
    public bool $onDemand;

    /**
     * Indicates if the subscription will pause at the next billing date.
     */
    #[Required('pause_at_next_billing_date')]
    public bool $pauseAtNextBillingDate;

    /**
     * Number of payment frequency intervals.
     */
    #[Required('payment_frequency_count')]
    public int $paymentFrequencyCount;

    /**
     * Time interval for payment frequency (e.g. month, year).
     *
     * @var value-of<TimeInterval> $paymentFrequencyInterval
     */
    #[Required('payment_frequency_interval', enum: TimeInterval::class)]
    public string $paymentFrequencyInterval;

    /**
     * Timestamp of the last payment. Indicates the start of current billing period.
     */
    #[Required('previous_billing_date')]
    public \DateTimeInterface $previousBillingDate;

    /**
     * Identifier of the product associated with this subscription.
     */
    #[Required('product_id')]
    public string $productID;

    /**
     * Number of units/items included in the subscription.
     */
    #[Required]
    public int $quantity;

    /**
     * Amount charged before tax for each recurring payment in the currency's smallest unit
     * (cents for USD, yen for JPY, fils for KWD).
     */
    #[Required('recurring_pre_tax_amount')]
    public int $recurringPreTaxAmount;

    /**
     * Current status of the subscription.
     *
     * @var value-of<SubscriptionStatus> $status
     */
    #[Required(enum: SubscriptionStatus::class)]
    public string $status;

    /**
     * Unique identifier for the subscription.
     */
    #[Required('subscription_id')]
    public string $subscriptionID;

    /**
     * Number of subscription period intervals.
     */
    #[Required('subscription_period_count')]
    public int $subscriptionPeriodCount;

    /**
     * Time interval for the subscription period (e.g. month, year).
     *
     * @var value-of<TimeInterval> $subscriptionPeriodInterval
     */
    #[Required('subscription_period_interval', enum: TimeInterval::class)]
    public string $subscriptionPeriodInterval;

    /**
     * Indicates if the recurring_pre_tax_amount is tax inclusive.
     */
    #[Required('tax_inclusive')]
    public bool $taxInclusive;

    /**
     * Number of days in the trial period (0 if no trial).
     */
    #[Required('trial_period_days')]
    public int $trialPeriodDays;

    /**
     * The type of the trial. `none` when the subscription has no trial. An imported
     * subscription shows `none`.
     *
     * @var value-of<TrialType> $trialType
     */
    #[Required('trial_type', enum: TrialType::class)]
    public string $trialType;

    /**
     * Cancelled timestamp if the subscription is cancelled.
     */
    #[Optional('cancelled_at', nullable: true)]
    public ?\DateTimeInterface $cancelledAt;

    /**
     * The caller that cancelled the subscription or scheduled its cancel.
     * `null` when no caller is known, for example when the system cancelled
     * the subscription.
     */
    #[Optional('cancelled_by', nullable: true)]
    public ?SubscriptionCancelledBy $cancelledBy;

    /**
     * How an invoice-led subscription collects each invoice. `null` for `normal`.
     *
     * @var value-of<CollectionMethod>|null $collectionMethod
     */
    #[Optional(
        'collection_method',
        enum: CollectionMethod::class,
        nullable: true
    )]
    public ?string $collectionMethod;

    /**
     * Business / legal name associated with the tax id (B2B). When set this is
     * used on the invoice in place of the customer's personal name.
     */
    #[Optional('customer_business_name', nullable: true)]
    public ?string $customerBusinessName;

    /**
     * DEPRECATED: Use discounts[].cycles_remaining instead.
     */
    #[Optional('discount_cycles_remaining', nullable: true)]
    public ?int $discountCyclesRemaining;

    /**
     * DEPRECATED: Use discounts instead.
     */
    #[Optional('discount_id', nullable: true)]
    public ?string $discountID;

    /**
     * Timestamp when the subscription was paused, if it currently is (or is
     * `OnHold` due to an unresolved pause settlement). `null` otherwise.
     */
    #[Optional('paused_at', nullable: true)]
    public ?\DateTimeInterface $pausedAt;

    /**
     * Saved payment method id used for recurring charges.
     */
    #[Optional('payment_method_id', nullable: true)]
    public ?string $paymentMethodID;

    /**
     * Days from the invoice date to the due date. `null` for `normal`.
     */
    #[Optional('payment_terms_days', nullable: true)]
    public ?int $paymentTermsDays;

    /**
     * Name of the product associated with this subscription.
     */
    #[Optional('product_name', nullable: true)]
    public ?string $productName;

    /**
     * The date of the automatic resume of a paused subscription, or of a scheduled pause.
     * `null` when the subscription has no resume date.
     */
    #[Optional('resumes_at', nullable: true)]
    public ?\DateTimeInterface $resumesAt;

    /**
     * Scheduled plan change details, if any.
     */
    #[Optional('scheduled_change', nullable: true)]
    public ?ScheduledPlanChange $scheduledChange;

    /**
     * Tax identifier provided for this subscription (if applicable).
     */
    #[Optional('tax_id', nullable: true)]
    public ?string $taxID;

    /**
     * Per-unit trial amount after discounts, snapshotted at subscription creation
     * (price currency minor units, pre-quantity, pre-tax). Null for a free trial or no trial.
     */
    #[Optional('trial_amount', nullable: true)]
    public ?int $trialAmount;

    /**
     * The time when the trial ends. While the trial runs, it is equal to `next_billing_date`.
     * After the trial, it is the start of the first paid billing period, and it does not change.
     * `null` when the subscription has no trial. A trial runs when `status` is `active` and
     * `trial_end` is after the current time.
     */
    #[Optional('trial_end', nullable: true)]
    public ?\DateTimeInterface $trialEnd;

    /**
     * The time when the trial started. This is the activation time of the subscription. `null`
     * when the subscription has no trial.
     */
    #[Optional('trial_start', nullable: true)]
    public ?\DateTimeInterface $trialStart;

    /**
     * When the unbilled usage reaches this amount, Dodo Payments charges the unbilled usage at
     * once. Represented in the lowest denomination of the subscription currency. `null` when the
     * subscription has no usage threshold.
     */
    #[Optional('usage_threshold_amount', nullable: true)]
    public ?int $usageThresholdAmount;

    /**
     * The subscription status after a failed threshold payment. `null` when the subscription has
     * no usage threshold.
     *
     * @var value-of<UsageThresholdFailureAction>|null $usageThresholdFailureAction
     */
    #[Optional(
        'usage_threshold_failure_action',
        enum: UsageThresholdFailureAction::class,
        nullable: true,
    )]
    public ?string $usageThresholdFailureAction;

    /**
     * `new SubscriptionListResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SubscriptionListResponse::with(
     *   billing: ...,
     *   billingMode: ...,
     *   cancelAtNextBillingDate: ...,
     *   createdAt: ...,
     *   currency: ...,
     *   customer: ...,
     *   discounts: ...,
     *   hasPaymentMethod: ...,
     *   metadata: ...,
     *   nextBillingDate: ...,
     *   onDemand: ...,
     *   pauseAtNextBillingDate: ...,
     *   paymentFrequencyCount: ...,
     *   paymentFrequencyInterval: ...,
     *   previousBillingDate: ...,
     *   productID: ...,
     *   quantity: ...,
     *   recurringPreTaxAmount: ...,
     *   status: ...,
     *   subscriptionID: ...,
     *   subscriptionPeriodCount: ...,
     *   subscriptionPeriodInterval: ...,
     *   taxInclusive: ...,
     *   trialPeriodDays: ...,
     *   trialType: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SubscriptionListResponse)
     *   ->withBilling(...)
     *   ->withBillingMode(...)
     *   ->withCancelAtNextBillingDate(...)
     *   ->withCreatedAt(...)
     *   ->withCurrency(...)
     *   ->withCustomer(...)
     *   ->withDiscounts(...)
     *   ->withHasPaymentMethod(...)
     *   ->withMetadata(...)
     *   ->withNextBillingDate(...)
     *   ->withOnDemand(...)
     *   ->withPauseAtNextBillingDate(...)
     *   ->withPaymentFrequencyCount(...)
     *   ->withPaymentFrequencyInterval(...)
     *   ->withPreviousBillingDate(...)
     *   ->withProductID(...)
     *   ->withQuantity(...)
     *   ->withRecurringPreTaxAmount(...)
     *   ->withStatus(...)
     *   ->withSubscriptionID(...)
     *   ->withSubscriptionPeriodCount(...)
     *   ->withSubscriptionPeriodInterval(...)
     *   ->withTaxInclusive(...)
     *   ->withTrialPeriodDays(...)
     *   ->withTrialType(...)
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
     * @param BillingAddress|BillingAddressShape $billing
     * @param BillingMode|value-of<BillingMode> $billingMode
     * @param Currency|value-of<Currency> $currency
     * @param CustomerLimitedDetails|CustomerLimitedDetailsShape $customer
     * @param list<Discount|DiscountShape> $discounts
     * @param array<string,MetadataItemShape> $metadata
     * @param TimeInterval|value-of<TimeInterval> $paymentFrequencyInterval
     * @param SubscriptionStatus|value-of<SubscriptionStatus> $status
     * @param TimeInterval|value-of<TimeInterval> $subscriptionPeriodInterval
     * @param TrialType|value-of<TrialType> $trialType
     * @param SubscriptionCancelledBy|SubscriptionCancelledByShape|null $cancelledBy
     * @param CollectionMethod|value-of<CollectionMethod>|null $collectionMethod
     * @param ScheduledPlanChange|ScheduledPlanChangeShape|null $scheduledChange
     * @param UsageThresholdFailureAction|value-of<UsageThresholdFailureAction>|null $usageThresholdFailureAction
     */
    public static function with(
        BillingAddress|array $billing,
        BillingMode|string $billingMode,
        bool $cancelAtNextBillingDate,
        \DateTimeInterface $createdAt,
        Currency|string $currency,
        CustomerLimitedDetails|array $customer,
        array $discounts,
        bool $hasPaymentMethod,
        array $metadata,
        \DateTimeInterface $nextBillingDate,
        bool $onDemand,
        bool $pauseAtNextBillingDate,
        int $paymentFrequencyCount,
        TimeInterval|string $paymentFrequencyInterval,
        \DateTimeInterface $previousBillingDate,
        string $productID,
        int $quantity,
        int $recurringPreTaxAmount,
        SubscriptionStatus|string $status,
        string $subscriptionID,
        int $subscriptionPeriodCount,
        TimeInterval|string $subscriptionPeriodInterval,
        bool $taxInclusive,
        int $trialPeriodDays,
        TrialType|string $trialType,
        ?\DateTimeInterface $cancelledAt = null,
        SubscriptionCancelledBy|array|null $cancelledBy = null,
        CollectionMethod|string|null $collectionMethod = null,
        ?string $customerBusinessName = null,
        ?int $discountCyclesRemaining = null,
        ?string $discountID = null,
        ?\DateTimeInterface $pausedAt = null,
        ?string $paymentMethodID = null,
        ?int $paymentTermsDays = null,
        ?string $productName = null,
        ?\DateTimeInterface $resumesAt = null,
        ScheduledPlanChange|array|null $scheduledChange = null,
        ?string $taxID = null,
        ?int $trialAmount = null,
        ?\DateTimeInterface $trialEnd = null,
        ?\DateTimeInterface $trialStart = null,
        ?int $usageThresholdAmount = null,
        UsageThresholdFailureAction|string|null $usageThresholdFailureAction = null,
    ): self {
        $self = new self;

        $self['billing'] = $billing;
        $self['billingMode'] = $billingMode;
        $self['cancelAtNextBillingDate'] = $cancelAtNextBillingDate;
        $self['createdAt'] = $createdAt;
        $self['currency'] = $currency;
        $self['customer'] = $customer;
        $self['discounts'] = $discounts;
        $self['hasPaymentMethod'] = $hasPaymentMethod;
        $self['metadata'] = $metadata;
        $self['nextBillingDate'] = $nextBillingDate;
        $self['onDemand'] = $onDemand;
        $self['pauseAtNextBillingDate'] = $pauseAtNextBillingDate;
        $self['paymentFrequencyCount'] = $paymentFrequencyCount;
        $self['paymentFrequencyInterval'] = $paymentFrequencyInterval;
        $self['previousBillingDate'] = $previousBillingDate;
        $self['productID'] = $productID;
        $self['quantity'] = $quantity;
        $self['recurringPreTaxAmount'] = $recurringPreTaxAmount;
        $self['status'] = $status;
        $self['subscriptionID'] = $subscriptionID;
        $self['subscriptionPeriodCount'] = $subscriptionPeriodCount;
        $self['subscriptionPeriodInterval'] = $subscriptionPeriodInterval;
        $self['taxInclusive'] = $taxInclusive;
        $self['trialPeriodDays'] = $trialPeriodDays;
        $self['trialType'] = $trialType;

        null !== $cancelledAt && $self['cancelledAt'] = $cancelledAt;
        null !== $cancelledBy && $self['cancelledBy'] = $cancelledBy;
        null !== $collectionMethod && $self['collectionMethod'] = $collectionMethod;
        null !== $customerBusinessName && $self['customerBusinessName'] = $customerBusinessName;
        null !== $discountCyclesRemaining && $self['discountCyclesRemaining'] = $discountCyclesRemaining;
        null !== $discountID && $self['discountID'] = $discountID;
        null !== $pausedAt && $self['pausedAt'] = $pausedAt;
        null !== $paymentMethodID && $self['paymentMethodID'] = $paymentMethodID;
        null !== $paymentTermsDays && $self['paymentTermsDays'] = $paymentTermsDays;
        null !== $productName && $self['productName'] = $productName;
        null !== $resumesAt && $self['resumesAt'] = $resumesAt;
        null !== $scheduledChange && $self['scheduledChange'] = $scheduledChange;
        null !== $taxID && $self['taxID'] = $taxID;
        null !== $trialAmount && $self['trialAmount'] = $trialAmount;
        null !== $trialEnd && $self['trialEnd'] = $trialEnd;
        null !== $trialStart && $self['trialStart'] = $trialStart;
        null !== $usageThresholdAmount && $self['usageThresholdAmount'] = $usageThresholdAmount;
        null !== $usageThresholdFailureAction && $self['usageThresholdFailureAction'] = $usageThresholdFailureAction;

        return $self;
    }

    /**
     * Billing address details for payments.
     *
     * @param BillingAddress|BillingAddressShape $billing
     */
    public function withBilling(BillingAddress|array $billing): self
    {
        $self = clone $this;
        $self['billing'] = $billing;

        return $self;
    }

    /**
     * `invoice_led` when invoices bill the subscription. `normal` otherwise.
     *
     * @param BillingMode|value-of<BillingMode> $billingMode
     */
    public function withBillingMode(BillingMode|string $billingMode): self
    {
        $self = clone $this;
        $self['billingMode'] = $billingMode;

        return $self;
    }

    /**
     * Indicates if the subscription will cancel at the next billing date.
     */
    public function withCancelAtNextBillingDate(
        bool $cancelAtNextBillingDate
    ): self {
        $self = clone $this;
        $self['cancelAtNextBillingDate'] = $cancelAtNextBillingDate;

        return $self;
    }

    /**
     * Timestamp when the subscription was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Currency used for the subscription payments.
     *
     * @param Currency|value-of<Currency> $currency
     */
    public function withCurrency(Currency|string $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }

    /**
     * Customer details associated with the subscription.
     *
     * @param CustomerLimitedDetails|CustomerLimitedDetailsShape $customer
     */
    public function withCustomer(CustomerLimitedDetails|array $customer): self
    {
        $self = clone $this;
        $self['customer'] = $customer;

        return $self;
    }

    /**
     * All stacked discounts applied, in order of application.
     *
     * @param list<Discount|DiscountShape> $discounts
     */
    public function withDiscounts(array $discounts): self
    {
        $self = clone $this;
        $self['discounts'] = $discounts;

        return $self;
    }

    /**
     * Whether a payment method is on file. False while a card-optional
     * subscription waits for the customer to add one.
     */
    public function withHasPaymentMethod(bool $hasPaymentMethod): self
    {
        $self = clone $this;
        $self['hasPaymentMethod'] = $hasPaymentMethod;

        return $self;
    }

    /**
     * Additional custom data associated with the subscription.
     *
     * @param array<string,MetadataItemShape> $metadata
     */
    public function withMetadata(array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * Timestamp of the next scheduled billing. Indicates the end of current billing period.
     */
    public function withNextBillingDate(
        \DateTimeInterface $nextBillingDate
    ): self {
        $self = clone $this;
        $self['nextBillingDate'] = $nextBillingDate;

        return $self;
    }

    /**
     * Wether the subscription is on-demand or not.
     */
    public function withOnDemand(bool $onDemand): self
    {
        $self = clone $this;
        $self['onDemand'] = $onDemand;

        return $self;
    }

    /**
     * Indicates if the subscription will pause at the next billing date.
     */
    public function withPauseAtNextBillingDate(
        bool $pauseAtNextBillingDate
    ): self {
        $self = clone $this;
        $self['pauseAtNextBillingDate'] = $pauseAtNextBillingDate;

        return $self;
    }

    /**
     * Number of payment frequency intervals.
     */
    public function withPaymentFrequencyCount(int $paymentFrequencyCount): self
    {
        $self = clone $this;
        $self['paymentFrequencyCount'] = $paymentFrequencyCount;

        return $self;
    }

    /**
     * Time interval for payment frequency (e.g. month, year).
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
     * Timestamp of the last payment. Indicates the start of current billing period.
     */
    public function withPreviousBillingDate(
        \DateTimeInterface $previousBillingDate
    ): self {
        $self = clone $this;
        $self['previousBillingDate'] = $previousBillingDate;

        return $self;
    }

    /**
     * Identifier of the product associated with this subscription.
     */
    public function withProductID(string $productID): self
    {
        $self = clone $this;
        $self['productID'] = $productID;

        return $self;
    }

    /**
     * Number of units/items included in the subscription.
     */
    public function withQuantity(int $quantity): self
    {
        $self = clone $this;
        $self['quantity'] = $quantity;

        return $self;
    }

    /**
     * Amount charged before tax for each recurring payment in the currency's smallest unit
     * (cents for USD, yen for JPY, fils for KWD).
     */
    public function withRecurringPreTaxAmount(int $recurringPreTaxAmount): self
    {
        $self = clone $this;
        $self['recurringPreTaxAmount'] = $recurringPreTaxAmount;

        return $self;
    }

    /**
     * Current status of the subscription.
     *
     * @param SubscriptionStatus|value-of<SubscriptionStatus> $status
     */
    public function withStatus(SubscriptionStatus|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Unique identifier for the subscription.
     */
    public function withSubscriptionID(string $subscriptionID): self
    {
        $self = clone $this;
        $self['subscriptionID'] = $subscriptionID;

        return $self;
    }

    /**
     * Number of subscription period intervals.
     */
    public function withSubscriptionPeriodCount(
        int $subscriptionPeriodCount
    ): self {
        $self = clone $this;
        $self['subscriptionPeriodCount'] = $subscriptionPeriodCount;

        return $self;
    }

    /**
     * Time interval for the subscription period (e.g. month, year).
     *
     * @param TimeInterval|value-of<TimeInterval> $subscriptionPeriodInterval
     */
    public function withSubscriptionPeriodInterval(
        TimeInterval|string $subscriptionPeriodInterval
    ): self {
        $self = clone $this;
        $self['subscriptionPeriodInterval'] = $subscriptionPeriodInterval;

        return $self;
    }

    /**
     * Indicates if the recurring_pre_tax_amount is tax inclusive.
     */
    public function withTaxInclusive(bool $taxInclusive): self
    {
        $self = clone $this;
        $self['taxInclusive'] = $taxInclusive;

        return $self;
    }

    /**
     * Number of days in the trial period (0 if no trial).
     */
    public function withTrialPeriodDays(int $trialPeriodDays): self
    {
        $self = clone $this;
        $self['trialPeriodDays'] = $trialPeriodDays;

        return $self;
    }

    /**
     * The type of the trial. `none` when the subscription has no trial. An imported
     * subscription shows `none`.
     *
     * @param TrialType|value-of<TrialType> $trialType
     */
    public function withTrialType(TrialType|string $trialType): self
    {
        $self = clone $this;
        $self['trialType'] = $trialType;

        return $self;
    }

    /**
     * Cancelled timestamp if the subscription is cancelled.
     */
    public function withCancelledAt(?\DateTimeInterface $cancelledAt): self
    {
        $self = clone $this;
        $self['cancelledAt'] = $cancelledAt;

        return $self;
    }

    /**
     * The caller that cancelled the subscription or scheduled its cancel.
     * `null` when no caller is known, for example when the system cancelled
     * the subscription.
     *
     * @param SubscriptionCancelledBy|SubscriptionCancelledByShape|null $cancelledBy
     */
    public function withCancelledBy(
        SubscriptionCancelledBy|array|null $cancelledBy
    ): self {
        $self = clone $this;
        $self['cancelledBy'] = $cancelledBy;

        return $self;
    }

    /**
     * How an invoice-led subscription collects each invoice. `null` for `normal`.
     *
     * @param CollectionMethod|value-of<CollectionMethod>|null $collectionMethod
     */
    public function withCollectionMethod(
        CollectionMethod|string|null $collectionMethod
    ): self {
        $self = clone $this;
        $self['collectionMethod'] = $collectionMethod;

        return $self;
    }

    /**
     * Business / legal name associated with the tax id (B2B). When set this is
     * used on the invoice in place of the customer's personal name.
     */
    public function withCustomerBusinessName(
        ?string $customerBusinessName
    ): self {
        $self = clone $this;
        $self['customerBusinessName'] = $customerBusinessName;

        return $self;
    }

    /**
     * DEPRECATED: Use discounts[].cycles_remaining instead.
     */
    public function withDiscountCyclesRemaining(
        ?int $discountCyclesRemaining
    ): self {
        $self = clone $this;
        $self['discountCyclesRemaining'] = $discountCyclesRemaining;

        return $self;
    }

    /**
     * DEPRECATED: Use discounts instead.
     */
    public function withDiscountID(?string $discountID): self
    {
        $self = clone $this;
        $self['discountID'] = $discountID;

        return $self;
    }

    /**
     * Timestamp when the subscription was paused, if it currently is (or is
     * `OnHold` due to an unresolved pause settlement). `null` otherwise.
     */
    public function withPausedAt(?\DateTimeInterface $pausedAt): self
    {
        $self = clone $this;
        $self['pausedAt'] = $pausedAt;

        return $self;
    }

    /**
     * Saved payment method id used for recurring charges.
     */
    public function withPaymentMethodID(?string $paymentMethodID): self
    {
        $self = clone $this;
        $self['paymentMethodID'] = $paymentMethodID;

        return $self;
    }

    /**
     * Days from the invoice date to the due date. `null` for `normal`.
     */
    public function withPaymentTermsDays(?int $paymentTermsDays): self
    {
        $self = clone $this;
        $self['paymentTermsDays'] = $paymentTermsDays;

        return $self;
    }

    /**
     * Name of the product associated with this subscription.
     */
    public function withProductName(?string $productName): self
    {
        $self = clone $this;
        $self['productName'] = $productName;

        return $self;
    }

    /**
     * The date of the automatic resume of a paused subscription, or of a scheduled pause.
     * `null` when the subscription has no resume date.
     */
    public function withResumesAt(?\DateTimeInterface $resumesAt): self
    {
        $self = clone $this;
        $self['resumesAt'] = $resumesAt;

        return $self;
    }

    /**
     * Scheduled plan change details, if any.
     *
     * @param ScheduledPlanChange|ScheduledPlanChangeShape|null $scheduledChange
     */
    public function withScheduledChange(
        ScheduledPlanChange|array|null $scheduledChange
    ): self {
        $self = clone $this;
        $self['scheduledChange'] = $scheduledChange;

        return $self;
    }

    /**
     * Tax identifier provided for this subscription (if applicable).
     */
    public function withTaxID(?string $taxID): self
    {
        $self = clone $this;
        $self['taxID'] = $taxID;

        return $self;
    }

    /**
     * Per-unit trial amount after discounts, snapshotted at subscription creation
     * (price currency minor units, pre-quantity, pre-tax). Null for a free trial or no trial.
     */
    public function withTrialAmount(?int $trialAmount): self
    {
        $self = clone $this;
        $self['trialAmount'] = $trialAmount;

        return $self;
    }

    /**
     * The time when the trial ends. While the trial runs, it is equal to `next_billing_date`.
     * After the trial, it is the start of the first paid billing period, and it does not change.
     * `null` when the subscription has no trial. A trial runs when `status` is `active` and
     * `trial_end` is after the current time.
     */
    public function withTrialEnd(?\DateTimeInterface $trialEnd): self
    {
        $self = clone $this;
        $self['trialEnd'] = $trialEnd;

        return $self;
    }

    /**
     * The time when the trial started. This is the activation time of the subscription. `null`
     * when the subscription has no trial.
     */
    public function withTrialStart(?\DateTimeInterface $trialStart): self
    {
        $self = clone $this;
        $self['trialStart'] = $trialStart;

        return $self;
    }

    /**
     * When the unbilled usage reaches this amount, Dodo Payments charges the unbilled usage at
     * once. Represented in the lowest denomination of the subscription currency. `null` when the
     * subscription has no usage threshold.
     */
    public function withUsageThresholdAmount(?int $usageThresholdAmount): self
    {
        $self = clone $this;
        $self['usageThresholdAmount'] = $usageThresholdAmount;

        return $self;
    }

    /**
     * The subscription status after a failed threshold payment. `null` when the subscription has
     * no usage threshold.
     *
     * @param UsageThresholdFailureAction|value-of<UsageThresholdFailureAction>|null $usageThresholdFailureAction
     */
    public function withUsageThresholdFailureAction(
        UsageThresholdFailureAction|string|null $usageThresholdFailureAction
    ): self {
        $self = clone $this;
        $self['usageThresholdFailureAction'] = $usageThresholdFailureAction;

        return $self;
    }
}
