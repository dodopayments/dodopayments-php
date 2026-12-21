<?php

declare(strict_types=1);

namespace Dodopayments\Discounts;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Discounts\DiscountUpdateParams\CurrencyOption;
use Dodopayments\Discounts\DiscountUpdateParams\CustomerEligibility;
use Dodopayments\Misc\MetadataItem;

/**
 * PATCH /discounts/{discount_id}.
 *
 * @see Dodopayments\Services\DiscountsService::update()
 *
 * @phpstan-import-type MetadataItemVariants from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type CurrencyOptionShape from \Dodopayments\Discounts\DiscountUpdateParams\CurrencyOption
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 *
 * @phpstan-type DiscountUpdateParamsShape = array{
 *   amount?: int|null,
 *   code?: string|null,
 *   currencyOptions?: list<CurrencyOption|CurrencyOptionShape>|null,
 *   customerEligibility?: null|CustomerEligibility|value-of<CustomerEligibility>,
 *   expiresAt?: \DateTimeInterface|null,
 *   metadata?: array<string,MetadataItemShape>|null,
 *   name?: string|null,
 *   perCustomerUsageLimit?: int|null,
 *   preserveOnPlanChange?: bool|null,
 *   restrictedTo?: list<string>|null,
 *   startsAt?: \DateTimeInterface|null,
 *   subscriptionCycles?: int|null,
 *   type?: null|DiscountType|value-of<DiscountType>,
 *   usageLimit?: int|null,
 * }
 */
final class DiscountUpdateParams implements BaseModel
{
    /** @use SdkModel<DiscountUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * If present, update the discount amount in **basis points** (e.g., `540` = `5.4%`, `10000` = `100%`).
     *
     * Must be at least 1 if provided.
     */
    #[Optional(nullable: true)]
    public ?int $amount;

    /**
     * If present, update the discount code (uppercase).
     */
    #[Optional(nullable: true)]
    public ?string $code;

    /**
     * If present, fully replaces the discount's currency options (replace-set
     * semantics, like `restricted_to`). Send an empty array to clear them.
     *
     * @var list<CurrencyOption>|null $currencyOptions
     */
    #[Optional('currency_options', list: CurrencyOption::class, nullable: true)]
    public ?array $currencyOptions;

    /**
     * If present, update who may redeem this discount. Plain field (not
     * double-option): the DB column is `NOT NULL`, so it can never be cleared
     * back to unset, only changed to another `CustomerEligibility` value.
     *
     * @var value-of<CustomerEligibility>|null $customerEligibility
     */
    #[Optional(
        'customer_eligibility',
        enum: CustomerEligibility::class,
        nullable: true
    )]
    public ?string $customerEligibility;

    #[Optional('expires_at', nullable: true)]
    public ?\DateTimeInterface $expiresAt;

    /**
     * Additional metadata for the discount.
     *
     * @var array<string,MetadataItemVariants>|null $metadata
     */
    #[Optional(map: MetadataItem::class, nullable: true)]
    public ?array $metadata;

    #[Optional(nullable: true)]
    public ?string $name;

    /**
     * If present, update the per-customer usage limit (double-option: send
     * `null` to clear it back to unlimited). Must be `<= usage_limit` (the
     * value in effect after this patch) when both are set.
     */
    #[Optional('per_customer_usage_limit', nullable: true)]
    public ?int $perCustomerUsageLimit;

    /**
     * Whether this discount should be preserved when a subscription changes plans.
     * If not provided, the existing value is kept.
     */
    #[Optional('preserve_on_plan_change', nullable: true)]
    public ?bool $preserveOnPlanChange;

    /**
     * If present, replaces the full list with these product IDs and add-on IDs. Omit it to keep
     * the list. Send an empty array to remove all restrictions. A code made before add-on
     * discounts covers the add-ons of its listed products while the list holds no add-on ID.
     * A running subscription keeps its coverage until its next plan change.
     *
     * @var list<string>|null $restrictedTo
     */
    #[Optional('restricted_to', list: 'string', nullable: true)]
    public ?array $restrictedTo;

    /**
     * If present, update `starts_at` (double-option: send `null` to clear it).
     */
    #[Optional('starts_at', nullable: true)]
    public ?\DateTimeInterface $startsAt;

    /**
     * Number of subscription billing cycles this discount is valid for.
     * If not provided, the discount will be applied indefinitely to
     * all recurring payments related to the subscription.
     */
    #[Optional('subscription_cycles', nullable: true)]
    public ?int $subscriptionCycles;

    /**
     * If present, update the discount type (`percentage` or `flat`).
     *
     * @var value-of<DiscountType>|null $type
     */
    #[Optional(enum: DiscountType::class, nullable: true)]
    public ?string $type;

    #[Optional('usage_limit', nullable: true)]
    public ?int $usageLimit;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<CurrencyOption|CurrencyOptionShape>|null $currencyOptions
     * @param CustomerEligibility|value-of<CustomerEligibility>|null $customerEligibility
     * @param array<string,MetadataItemShape>|null $metadata
     * @param list<string>|null $restrictedTo
     * @param DiscountType|value-of<DiscountType>|null $type
     */
    public static function with(
        ?int $amount = null,
        ?string $code = null,
        ?array $currencyOptions = null,
        CustomerEligibility|string|null $customerEligibility = null,
        ?\DateTimeInterface $expiresAt = null,
        ?array $metadata = null,
        ?string $name = null,
        ?int $perCustomerUsageLimit = null,
        ?bool $preserveOnPlanChange = null,
        ?array $restrictedTo = null,
        ?\DateTimeInterface $startsAt = null,
        ?int $subscriptionCycles = null,
        DiscountType|string|null $type = null,
        ?int $usageLimit = null,
    ): self {
        $self = new self;

        null !== $amount && $self['amount'] = $amount;
        null !== $code && $self['code'] = $code;
        null !== $currencyOptions && $self['currencyOptions'] = $currencyOptions;
        null !== $customerEligibility && $self['customerEligibility'] = $customerEligibility;
        null !== $expiresAt && $self['expiresAt'] = $expiresAt;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $name && $self['name'] = $name;
        null !== $perCustomerUsageLimit && $self['perCustomerUsageLimit'] = $perCustomerUsageLimit;
        null !== $preserveOnPlanChange && $self['preserveOnPlanChange'] = $preserveOnPlanChange;
        null !== $restrictedTo && $self['restrictedTo'] = $restrictedTo;
        null !== $startsAt && $self['startsAt'] = $startsAt;
        null !== $subscriptionCycles && $self['subscriptionCycles'] = $subscriptionCycles;
        null !== $type && $self['type'] = $type;
        null !== $usageLimit && $self['usageLimit'] = $usageLimit;

        return $self;
    }

    /**
     * If present, update the discount amount in **basis points** (e.g., `540` = `5.4%`, `10000` = `100%`).
     *
     * Must be at least 1 if provided.
     */
    public function withAmount(?int $amount): self
    {
        $self = clone $this;
        $self['amount'] = $amount;

        return $self;
    }

    /**
     * If present, update the discount code (uppercase).
     */
    public function withCode(?string $code): self
    {
        $self = clone $this;
        $self['code'] = $code;

        return $self;
    }

    /**
     * If present, fully replaces the discount's currency options (replace-set
     * semantics, like `restricted_to`). Send an empty array to clear them.
     *
     * @param list<CurrencyOption|CurrencyOptionShape>|null $currencyOptions
     */
    public function withCurrencyOptions(?array $currencyOptions): self
    {
        $self = clone $this;
        $self['currencyOptions'] = $currencyOptions;

        return $self;
    }

    /**
     * If present, update who may redeem this discount. Plain field (not
     * double-option): the DB column is `NOT NULL`, so it can never be cleared
     * back to unset, only changed to another `CustomerEligibility` value.
     *
     * @param CustomerEligibility|value-of<CustomerEligibility>|null $customerEligibility
     */
    public function withCustomerEligibility(
        CustomerEligibility|string|null $customerEligibility
    ): self {
        $self = clone $this;
        $self['customerEligibility'] = $customerEligibility;

        return $self;
    }

    public function withExpiresAt(?\DateTimeInterface $expiresAt): self
    {
        $self = clone $this;
        $self['expiresAt'] = $expiresAt;

        return $self;
    }

    /**
     * Additional metadata for the discount.
     *
     * @param array<string,MetadataItemShape>|null $metadata
     */
    public function withMetadata(?array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * If present, update the per-customer usage limit (double-option: send
     * `null` to clear it back to unlimited). Must be `<= usage_limit` (the
     * value in effect after this patch) when both are set.
     */
    public function withPerCustomerUsageLimit(?int $perCustomerUsageLimit): self
    {
        $self = clone $this;
        $self['perCustomerUsageLimit'] = $perCustomerUsageLimit;

        return $self;
    }

    /**
     * Whether this discount should be preserved when a subscription changes plans.
     * If not provided, the existing value is kept.
     */
    public function withPreserveOnPlanChange(?bool $preserveOnPlanChange): self
    {
        $self = clone $this;
        $self['preserveOnPlanChange'] = $preserveOnPlanChange;

        return $self;
    }

    /**
     * If present, replaces the full list with these product IDs and add-on IDs. Omit it to keep
     * the list. Send an empty array to remove all restrictions. A code made before add-on
     * discounts covers the add-ons of its listed products while the list holds no add-on ID.
     * A running subscription keeps its coverage until its next plan change.
     *
     * @param list<string>|null $restrictedTo
     */
    public function withRestrictedTo(?array $restrictedTo): self
    {
        $self = clone $this;
        $self['restrictedTo'] = $restrictedTo;

        return $self;
    }

    /**
     * If present, update `starts_at` (double-option: send `null` to clear it).
     */
    public function withStartsAt(?\DateTimeInterface $startsAt): self
    {
        $self = clone $this;
        $self['startsAt'] = $startsAt;

        return $self;
    }

    /**
     * Number of subscription billing cycles this discount is valid for.
     * If not provided, the discount will be applied indefinitely to
     * all recurring payments related to the subscription.
     */
    public function withSubscriptionCycles(?int $subscriptionCycles): self
    {
        $self = clone $this;
        $self['subscriptionCycles'] = $subscriptionCycles;

        return $self;
    }

    /**
     * If present, update the discount type (`percentage` or `flat`).
     *
     * @param DiscountType|value-of<DiscountType>|null $type
     */
    public function withType(DiscountType|string|null $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    public function withUsageLimit(?int $usageLimit): self
    {
        $self = clone $this;
        $self['usageLimit'] = $usageLimit;

        return $self;
    }
}
