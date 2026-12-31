<?php

declare(strict_types=1);

namespace Dodopayments\Subscriptions;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\MetadataItem;
use Dodopayments\Payments\BillingAddress;
use Dodopayments\Subscriptions\SubscriptionUpdateParams\CancelReason;
use Dodopayments\Subscriptions\SubscriptionUpdateParams\CreditEntitlementCart;
use Dodopayments\Subscriptions\SubscriptionUpdateParams\DisableOnDemand;

/**
 * @see Dodopayments\Services\SubscriptionsService::update()
 *
 * @phpstan-import-type MetadataItemVariants from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type BillingAddressShape from \Dodopayments\Payments\BillingAddress
 * @phpstan-import-type CreditEntitlementCartShape from \Dodopayments\Subscriptions\SubscriptionUpdateParams\CreditEntitlementCart
 * @phpstan-import-type DisableOnDemandShape from \Dodopayments\Subscriptions\SubscriptionUpdateParams\DisableOnDemand
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 *
 * @phpstan-type SubscriptionUpdateParamsShape = array{
 *   billing?: null|BillingAddress|BillingAddressShape,
 *   cancelAtNextBillingDate?: bool|null,
 *   cancelReason?: null|CancelReason|value-of<CancelReason>,
 *   cancellationComment?: string|null,
 *   cancellationFeedback?: null|CancellationFeedback|value-of<CancellationFeedback>,
 *   creditEntitlementCart?: list<CreditEntitlementCart|CreditEntitlementCartShape>|null,
 *   customerBusinessName?: string|null,
 *   customerName?: string|null,
 *   disableOnDemand?: null|DisableOnDemand|DisableOnDemandShape,
 *   metadata?: array<string,MetadataItemShape>|null,
 *   nextBillingDate?: \DateTimeInterface|null,
 *   pause?: bool|null,
 *   pauseAtNextBillingDate?: bool|null,
 *   resumesAt?: \DateTimeInterface|null,
 *   status?: null|SubscriptionStatus|value-of<SubscriptionStatus>,
 *   subscriptionPeriodCount?: int|null,
 *   subscriptionPeriodInterval?: null|TimeInterval|value-of<TimeInterval>,
 *   taxID?: string|null,
 *   usageThresholdAmount?: int|null,
 *   usageThresholdFailureAction?: null|UsageThresholdFailureAction|value-of<UsageThresholdFailureAction>,
 * }
 */
final class SubscriptionUpdateParams implements BaseModel
{
    /** @use SdkModel<SubscriptionUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Optional(nullable: true)]
    public ?BillingAddress $billing;

    /**
     * When set, the subscription will remain active until the end of billing period.
     *
     * An on-demand subscription has no next billing date. For it, `true` fails with 400,
     * unless the same request sends `disable_on_demand`. `false` removes a scheduled cancel.
     * To cancel an on-demand subscription now, send `status: cancelled`.
     */
    #[Optional('cancel_at_next_billing_date', nullable: true)]
    public ?bool $cancelAtNextBillingDate;

    /** @var value-of<CancelReason>|null $cancelReason */
    #[Optional('cancel_reason', enum: CancelReason::class, nullable: true)]
    public ?string $cancelReason;

    /**
     * Free-text cancellation comment (only valid when cancelling or scheduling cancellation).
     */
    #[Optional('cancellation_comment', nullable: true)]
    public ?string $cancellationComment;

    /**
     * Customer-supplied churn reason (only valid when cancelling or scheduling cancellation).
     *
     * @var value-of<CancellationFeedback>|null $cancellationFeedback
     */
    #[Optional(
        'cancellation_feedback',
        enum: CancellationFeedback::class,
        nullable: true
    )]
    public ?string $cancellationFeedback;

    /**
     * Update credit entitlement cart settings.
     *
     * @var list<CreditEntitlementCart>|null $creditEntitlementCart
     */
    #[Optional(
        'credit_entitlement_cart',
        list: CreditEntitlementCart::class,
        nullable: true,
    )]
    public ?array $creditEntitlementCart;

    /**
     * Optional business / legal name associated with the tax id. When provided
     * together with a valid tax id for a B2B subscription, this name is rendered
     * on the invoice instead of the customer's personal name. Send `null` to
     * explicitly clear the business name.
     */
    #[Optional('customer_business_name', nullable: true)]
    public ?string $customerBusinessName;

    #[Optional('customer_name', nullable: true)]
    public ?string $customerName;

    #[Optional('disable_on_demand', nullable: true)]
    public ?DisableOnDemand $disableOnDemand;

    /**
     * Arbitrary key-value metadata. Values can be string, integer, number, or boolean.
     *
     * @var array<string,MetadataItemVariants>|null $metadata
     */
    #[Optional(map: MetadataItem::class, nullable: true)]
    public ?array $metadata;

    #[Optional('next_billing_date', nullable: true)]
    public ?\DateTimeInterface $nextBillingDate;

    /**
     * Removed. Use `status: paused` to pause and `status: active` to resume.
     * This field always fails with 422, so a caller still on it gets a loud
     * error instead of a silent no-op.
     */
    #[Optional(nullable: true)]
    public ?bool $pause;

    /**
     * `true` pauses the subscription at `next_billing_date`, the end of the paid period.
     * `false` removes the scheduled pause and its resume date. Send it alone, or with
     * `resumes_at`.
     */
    #[Optional('pause_at_next_billing_date', nullable: true)]
    public ?bool $pauseAtNextBillingDate;

    /**
     * The date of the automatic resume. On the resume date, the subscription becomes
     * `active` again and starts a new period. `null` removes the date. No field keeps the
     * current value.
     *
     * Send it with `pause_at_next_billing_date: true`, with `status: paused`, or alone for a
     * subscription that is paused or has a scheduled pause.
     */
    #[Optional('resumes_at', nullable: true)]
    public ?\DateTimeInterface $resumesAt;

    /**
     * Set to `cancelled` to cancel the subscription. See `cancel_reason`,
     * `cancellation_feedback`, `cancellation_comment`, and
     * `cancel_at_next_billing_date` for cancellation options.
     *
     * Set to `paused` to pause an active subscription.
     * Set to `active` to resume a `paused` subscription.
     * `active` also resumes an `on_hold` subscription that has an unpaid pause invoice.
     * This voids that invoice.
     *
     * Send `paused` or `active` alone. A request that combines either with any
     * other field fails with 422. `cancelled` is not exclusive this way — see
     * `cancel_reason` and friends below.
     *
     * @var value-of<SubscriptionStatus>|null $status
     */
    #[Optional(enum: SubscriptionStatus::class, nullable: true)]
    public ?string $status;

    /**
     * New number of `subscription_period_interval` units the subscription
     * entitlement should span. Used together with `subscription_period_interval`
     * to extend the subscription period. The resulting period must not be
     * shorter than the current one (this endpoint only extends).
     */
    #[Optional('subscription_period_count', nullable: true)]
    public ?int $subscriptionPeriodCount;

    /**
     * New interval unit for the subscription period. When changing the period,
     * this may be supplied alongside `subscription_period_count`; if omitted the
     * existing interval is retained.
     *
     * @var value-of<TimeInterval>|null $subscriptionPeriodInterval
     */
    #[Optional(
        'subscription_period_interval',
        enum: TimeInterval::class,
        nullable: true
    )]
    public ?string $subscriptionPeriodInterval;

    #[Optional('tax_id', nullable: true)]
    public ?string $taxID;

    /**
     * When the unbilled usage reaches this amount, Dodo Payments charges the unbilled usage at
     * once. Represented in the lowest denomination of the subscription currency. `null` removes
     * the usage threshold. No field keeps the current value.
     */
    #[Optional('usage_threshold_amount', nullable: true)]
    public ?int $usageThresholdAmount;

    /**
     * The subscription status after a failed threshold payment. The subscription must have a
     * usage threshold. No field keeps the current value.
     *
     * @var value-of<UsageThresholdFailureAction>|null $usageThresholdFailureAction
     */
    #[Optional(
        'usage_threshold_failure_action',
        enum: UsageThresholdFailureAction::class,
        nullable: true,
    )]
    public ?string $usageThresholdFailureAction;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param BillingAddress|BillingAddressShape|null $billing
     * @param CancelReason|value-of<CancelReason>|null $cancelReason
     * @param CancellationFeedback|value-of<CancellationFeedback>|null $cancellationFeedback
     * @param list<CreditEntitlementCart|CreditEntitlementCartShape>|null $creditEntitlementCart
     * @param DisableOnDemand|DisableOnDemandShape|null $disableOnDemand
     * @param array<string,MetadataItemShape>|null $metadata
     * @param SubscriptionStatus|value-of<SubscriptionStatus>|null $status
     * @param TimeInterval|value-of<TimeInterval>|null $subscriptionPeriodInterval
     * @param UsageThresholdFailureAction|value-of<UsageThresholdFailureAction>|null $usageThresholdFailureAction
     */
    public static function with(
        BillingAddress|array|null $billing = null,
        ?bool $cancelAtNextBillingDate = null,
        CancelReason|string|null $cancelReason = null,
        ?string $cancellationComment = null,
        CancellationFeedback|string|null $cancellationFeedback = null,
        ?array $creditEntitlementCart = null,
        ?string $customerBusinessName = null,
        ?string $customerName = null,
        DisableOnDemand|array|null $disableOnDemand = null,
        ?array $metadata = null,
        ?\DateTimeInterface $nextBillingDate = null,
        ?bool $pause = null,
        ?bool $pauseAtNextBillingDate = null,
        ?\DateTimeInterface $resumesAt = null,
        SubscriptionStatus|string|null $status = null,
        ?int $subscriptionPeriodCount = null,
        TimeInterval|string|null $subscriptionPeriodInterval = null,
        ?string $taxID = null,
        ?int $usageThresholdAmount = null,
        UsageThresholdFailureAction|string|null $usageThresholdFailureAction = null,
    ): self {
        $self = new self;

        null !== $billing && $self['billing'] = $billing;
        null !== $cancelAtNextBillingDate && $self['cancelAtNextBillingDate'] = $cancelAtNextBillingDate;
        null !== $cancelReason && $self['cancelReason'] = $cancelReason;
        null !== $cancellationComment && $self['cancellationComment'] = $cancellationComment;
        null !== $cancellationFeedback && $self['cancellationFeedback'] = $cancellationFeedback;
        null !== $creditEntitlementCart && $self['creditEntitlementCart'] = $creditEntitlementCart;
        null !== $customerBusinessName && $self['customerBusinessName'] = $customerBusinessName;
        null !== $customerName && $self['customerName'] = $customerName;
        null !== $disableOnDemand && $self['disableOnDemand'] = $disableOnDemand;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $nextBillingDate && $self['nextBillingDate'] = $nextBillingDate;
        null !== $pause && $self['pause'] = $pause;
        null !== $pauseAtNextBillingDate && $self['pauseAtNextBillingDate'] = $pauseAtNextBillingDate;
        null !== $resumesAt && $self['resumesAt'] = $resumesAt;
        null !== $status && $self['status'] = $status;
        null !== $subscriptionPeriodCount && $self['subscriptionPeriodCount'] = $subscriptionPeriodCount;
        null !== $subscriptionPeriodInterval && $self['subscriptionPeriodInterval'] = $subscriptionPeriodInterval;
        null !== $taxID && $self['taxID'] = $taxID;
        null !== $usageThresholdAmount && $self['usageThresholdAmount'] = $usageThresholdAmount;
        null !== $usageThresholdFailureAction && $self['usageThresholdFailureAction'] = $usageThresholdFailureAction;

        return $self;
    }

    /**
     * @param BillingAddress|BillingAddressShape|null $billing
     */
    public function withBilling(BillingAddress|array|null $billing): self
    {
        $self = clone $this;
        $self['billing'] = $billing;

        return $self;
    }

    /**
     * When set, the subscription will remain active until the end of billing period.
     *
     * An on-demand subscription has no next billing date. For it, `true` fails with 400,
     * unless the same request sends `disable_on_demand`. `false` removes a scheduled cancel.
     * To cancel an on-demand subscription now, send `status: cancelled`.
     */
    public function withCancelAtNextBillingDate(
        ?bool $cancelAtNextBillingDate
    ): self {
        $self = clone $this;
        $self['cancelAtNextBillingDate'] = $cancelAtNextBillingDate;

        return $self;
    }

    /**
     * @param CancelReason|value-of<CancelReason>|null $cancelReason
     */
    public function withCancelReason(
        CancelReason|string|null $cancelReason
    ): self {
        $self = clone $this;
        $self['cancelReason'] = $cancelReason;

        return $self;
    }

    /**
     * Free-text cancellation comment (only valid when cancelling or scheduling cancellation).
     */
    public function withCancellationComment(?string $cancellationComment): self
    {
        $self = clone $this;
        $self['cancellationComment'] = $cancellationComment;

        return $self;
    }

    /**
     * Customer-supplied churn reason (only valid when cancelling or scheduling cancellation).
     *
     * @param CancellationFeedback|value-of<CancellationFeedback>|null $cancellationFeedback
     */
    public function withCancellationFeedback(
        CancellationFeedback|string|null $cancellationFeedback
    ): self {
        $self = clone $this;
        $self['cancellationFeedback'] = $cancellationFeedback;

        return $self;
    }

    /**
     * Update credit entitlement cart settings.
     *
     * @param list<CreditEntitlementCart|CreditEntitlementCartShape>|null $creditEntitlementCart
     */
    public function withCreditEntitlementCart(
        ?array $creditEntitlementCart
    ): self {
        $self = clone $this;
        $self['creditEntitlementCart'] = $creditEntitlementCart;

        return $self;
    }

    /**
     * Optional business / legal name associated with the tax id. When provided
     * together with a valid tax id for a B2B subscription, this name is rendered
     * on the invoice instead of the customer's personal name. Send `null` to
     * explicitly clear the business name.
     */
    public function withCustomerBusinessName(
        ?string $customerBusinessName
    ): self {
        $self = clone $this;
        $self['customerBusinessName'] = $customerBusinessName;

        return $self;
    }

    public function withCustomerName(?string $customerName): self
    {
        $self = clone $this;
        $self['customerName'] = $customerName;

        return $self;
    }

    /**
     * @param DisableOnDemand|DisableOnDemandShape|null $disableOnDemand
     */
    public function withDisableOnDemand(
        DisableOnDemand|array|null $disableOnDemand
    ): self {
        $self = clone $this;
        $self['disableOnDemand'] = $disableOnDemand;

        return $self;
    }

    /**
     * Arbitrary key-value metadata. Values can be string, integer, number, or boolean.
     *
     * @param array<string,MetadataItemShape>|null $metadata
     */
    public function withMetadata(?array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    public function withNextBillingDate(
        ?\DateTimeInterface $nextBillingDate
    ): self {
        $self = clone $this;
        $self['nextBillingDate'] = $nextBillingDate;

        return $self;
    }

    /**
     * Removed. Use `status: paused` to pause and `status: active` to resume.
     * This field always fails with 422, so a caller still on it gets a loud
     * error instead of a silent no-op.
     */
    public function withPause(?bool $pause): self
    {
        $self = clone $this;
        $self['pause'] = $pause;

        return $self;
    }

    /**
     * `true` pauses the subscription at `next_billing_date`, the end of the paid period.
     * `false` removes the scheduled pause and its resume date. Send it alone, or with
     * `resumes_at`.
     */
    public function withPauseAtNextBillingDate(
        ?bool $pauseAtNextBillingDate
    ): self {
        $self = clone $this;
        $self['pauseAtNextBillingDate'] = $pauseAtNextBillingDate;

        return $self;
    }

    /**
     * The date of the automatic resume. On the resume date, the subscription becomes
     * `active` again and starts a new period. `null` removes the date. No field keeps the
     * current value.
     *
     * Send it with `pause_at_next_billing_date: true`, with `status: paused`, or alone for a
     * subscription that is paused or has a scheduled pause.
     */
    public function withResumesAt(?\DateTimeInterface $resumesAt): self
    {
        $self = clone $this;
        $self['resumesAt'] = $resumesAt;

        return $self;
    }

    /**
     * Set to `cancelled` to cancel the subscription. See `cancel_reason`,
     * `cancellation_feedback`, `cancellation_comment`, and
     * `cancel_at_next_billing_date` for cancellation options.
     *
     * Set to `paused` to pause an active subscription.
     * Set to `active` to resume a `paused` subscription.
     * `active` also resumes an `on_hold` subscription that has an unpaid pause invoice.
     * This voids that invoice.
     *
     * Send `paused` or `active` alone. A request that combines either with any
     * other field fails with 422. `cancelled` is not exclusive this way — see
     * `cancel_reason` and friends below.
     *
     * @param SubscriptionStatus|value-of<SubscriptionStatus>|null $status
     */
    public function withStatus(SubscriptionStatus|string|null $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * New number of `subscription_period_interval` units the subscription
     * entitlement should span. Used together with `subscription_period_interval`
     * to extend the subscription period. The resulting period must not be
     * shorter than the current one (this endpoint only extends).
     */
    public function withSubscriptionPeriodCount(
        ?int $subscriptionPeriodCount
    ): self {
        $self = clone $this;
        $self['subscriptionPeriodCount'] = $subscriptionPeriodCount;

        return $self;
    }

    /**
     * New interval unit for the subscription period. When changing the period,
     * this may be supplied alongside `subscription_period_count`; if omitted the
     * existing interval is retained.
     *
     * @param TimeInterval|value-of<TimeInterval>|null $subscriptionPeriodInterval
     */
    public function withSubscriptionPeriodInterval(
        TimeInterval|string|null $subscriptionPeriodInterval
    ): self {
        $self = clone $this;
        $self['subscriptionPeriodInterval'] = $subscriptionPeriodInterval;

        return $self;
    }

    public function withTaxID(?string $taxID): self
    {
        $self = clone $this;
        $self['taxID'] = $taxID;

        return $self;
    }

    /**
     * When the unbilled usage reaches this amount, Dodo Payments charges the unbilled usage at
     * once. Represented in the lowest denomination of the subscription currency. `null` removes
     * the usage threshold. No field keeps the current value.
     */
    public function withUsageThresholdAmount(?int $usageThresholdAmount): self
    {
        $self = clone $this;
        $self['usageThresholdAmount'] = $usageThresholdAmount;

        return $self;
    }

    /**
     * The subscription status after a failed threshold payment. The subscription must have a
     * usage threshold. No field keeps the current value.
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
