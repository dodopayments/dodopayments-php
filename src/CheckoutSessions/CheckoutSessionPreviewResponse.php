<?php

declare(strict_types=1);

namespace Dodopayments\CheckoutSessions;

use Dodopayments\CheckoutSessions\CheckoutSessionPreviewResponse\CurrentBreakup;
use Dodopayments\CheckoutSessions\CheckoutSessionPreviewResponse\DiscountHold;
use Dodopayments\CheckoutSessions\CheckoutSessionPreviewResponse\ProductCart;
use Dodopayments\CheckoutSessions\CheckoutSessionPreviewResponse\RecurringBreakup;
use Dodopayments\CheckoutSessions\CheckoutSessionPreviewResponse\Subscription;
use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\CountryCode;
use Dodopayments\Misc\Currency;
use Dodopayments\Subscriptions\FuturePayment;

/**
 * The quote of a session, and the merchant data that only the preview shows.
 *
 * @phpstan-import-type CurrentBreakupShape from \Dodopayments\CheckoutSessions\CheckoutSessionPreviewResponse\CurrentBreakup
 * @phpstan-import-type ProductCartShape from \Dodopayments\CheckoutSessions\CheckoutSessionPreviewResponse\ProductCart
 * @phpstan-import-type DiscountCoverageShape from \Dodopayments\CheckoutSessions\DiscountCoverage
 * @phpstan-import-type DiscountHoldShape from \Dodopayments\CheckoutSessions\CheckoutSessionPreviewResponse\DiscountHold
 * @phpstan-import-type FuturePaymentShape from \Dodopayments\Subscriptions\FuturePayment
 * @phpstan-import-type RecurringBreakupShape from \Dodopayments\CheckoutSessions\CheckoutSessionPreviewResponse\RecurringBreakup
 * @phpstan-import-type SubscriptionShape from \Dodopayments\CheckoutSessions\CheckoutSessionPreviewResponse\Subscription
 *
 * @phpstan-type CheckoutSessionPreviewResponseShape = array{
 *   billingCountry: CountryCode|value-of<CountryCode>,
 *   currency: Currency|value-of<Currency>,
 *   currentBreakup: CurrentBreakup|CurrentBreakupShape,
 *   isByop: bool,
 *   paymentMethodRequired: bool,
 *   productCart: list<ProductCart|ProductCartShape>,
 *   totalPrice: int,
 *   discountCoverage?: list<DiscountCoverage|DiscountCoverageShape>|null,
 *   discountHolds?: list<DiscountHold|DiscountHoldShape>|null,
 *   futurePayments?: list<FuturePayment|FuturePaymentShape>|null,
 *   nextBillingDate?: \DateTimeInterface|null,
 *   recurringBreakup?: null|RecurringBreakup|RecurringBreakupShape,
 *   subscriptions?: list<Subscription|SubscriptionShape>|null,
 *   taxIDBusinessName?: string|null,
 *   taxIDErrMsg?: string|null,
 *   taxIDFormatName?: string|null,
 *   totalTax?: int|null,
 *   trialAmount?: int|null,
 *   trialPeriodDays?: int|null,
 * }
 */
final class CheckoutSessionPreviewResponse implements BaseModel
{
    /** @use SdkModel<CheckoutSessionPreviewResponseShape> */
    use SdkModel;

    /**
     * Billing country.
     *
     * @var value-of<CountryCode> $billingCountry
     */
    #[Required('billing_country', enum: CountryCode::class)]
    public string $billingCountry;

    /**
     * Currency in which the calculations were made.
     *
     * @var value-of<Currency> $currency
     */
    #[Required(enum: Currency::class)]
    public string $currency;

    /**
     * Breakup of the current payment.
     */
    #[Required('current_breakup')]
    public CurrentBreakup $currentBreakup;

    /**
     * Whether the payment will be routed through the merchant's own
     * processor (BYOP). True when the session's business has a BYOP route
     * configured for the billing country; in that case the quoted amounts
     * exclude Dodo-computed tax because the merchant is MoR and owns tax.
     */
    #[Required('is_byop')]
    public bool $isByop;

    /**
     * False when the customer can confirm this session with no card: a
     * one-time cart whose total due today is 0, or a subscription cart that
     * passes the card-optional gate. True for every other cart.
     */
    #[Required('payment_method_required')]
    public bool $paymentMethodRequired;

    /**
     * The total product cart.
     *
     * @var list<ProductCart> $productCart
     */
    #[Required('product_cart', list: ProductCart::class)]
    public array $productCart;

    /**
     * Total calculate price of the product cart.
     */
    #[Required('total_price')]
    public int $totalPrice;

    /**
     * The lines that each code covers. Absent when the add-on discounts are off.
     *
     * @var list<DiscountCoverage>|null $discountCoverage
     */
    #[Optional(
        'discount_coverage',
        list: DiscountCoverage::class,
        nullable: true
    )]
    public ?array $discountCoverage;

    /**
     * The codes that reached `usage_limit` only because unpaid payments hold uses of them. A new
     * customer cannot redeem such a code.
     *
     * @var list<DiscountHold>|null $discountHolds
     */
    #[Optional('discount_holds', list: DiscountHold::class)]
    public ?array $discountHolds;

    /**
     * The renewals of the subscription, one item each time a code ends. Empty for a cart of
     * more than one subscription: `subscriptions` gives the renewals of each one. Absent when the
     * add-on discounts are off.
     *
     * @var list<FuturePayment>|null $futurePayments
     */
    #[Optional('future_payments', list: FuturePayment::class, nullable: true)]
    public ?array $futurePayments;

    /**
     * The upcoming billing date for subscriptions, computed relative to now:
     * with a trial it is `now + trial_period_days`, otherwise `now + payment
     * frequency`. `None` for one-time-only carts. This is a preview estimate;
     * the authoritative value is set when the subscription activates.
     * For a cart of more than one subscription, this is the earliest date of the cart.
     * `subscriptions` gives the date of each subscription.
     */
    #[Optional('next_billing_date', nullable: true)]
    public ?\DateTimeInterface $nextBillingDate;

    /**
     * Breakup of recurring payments (None for one-time only).
     */
    #[Optional('recurring_breakup', nullable: true)]
    public ?RecurringBreakup $recurringBreakup;

    /**
     * One entry for each subscription of a cart that holds more than one. Each
     * subscription renews on its own schedule, so the checkout shows each one here.
     *
     * @var list<Subscription>|null $subscriptions
     */
    #[Optional(list: Subscription::class, nullable: true)]
    public ?array $subscriptions;

    /**
     * Registered business name from the official registry (EU/GB/AU) when found.
     */
    #[Optional('tax_id_business_name', nullable: true)]
    public ?string $taxIDBusinessName;

    /**
     * Error message if tax ID validation failed.
     */
    #[Optional('tax_id_err_msg', nullable: true)]
    public ?string $taxIDErrMsg;

    /**
     * The matched tax ID notation (e.g. "VAT Number", "GSTIN") when valid.
     */
    #[Optional('tax_id_format_name', nullable: true)]
    public ?string $taxIDFormatName;

    /**
     * Total tax.
     */
    #[Optional('total_tax', nullable: true)]
    public ?int $totalTax;

    /**
     * Per-unit trial amount after discounts, in the price currency's minor units
     * (pre-quantity, pre-tax; see `current_breakup` for the taxed total due today).
     * Only present for a paid trial; `None` for a free trial or no trial.
     * Always `None` for a cart of more than one subscription.
     */
    #[Optional('trial_amount', nullable: true)]
    public ?int $trialAmount;

    /**
     * Effective trial duration in days for the subscription line, when
     * there's a trial (free or paid). `None` if no subscription or no trial.
     * Always `None` for a cart of more than one subscription. Read the trial of each
     * subscription from `subscriptions`.
     */
    #[Optional('trial_period_days', nullable: true)]
    public ?int $trialPeriodDays;

    /**
     * `new CheckoutSessionPreviewResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CheckoutSessionPreviewResponse::with(
     *   billingCountry: ...,
     *   currency: ...,
     *   currentBreakup: ...,
     *   isByop: ...,
     *   paymentMethodRequired: ...,
     *   productCart: ...,
     *   totalPrice: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CheckoutSessionPreviewResponse)
     *   ->withBillingCountry(...)
     *   ->withCurrency(...)
     *   ->withCurrentBreakup(...)
     *   ->withIsByop(...)
     *   ->withPaymentMethodRequired(...)
     *   ->withProductCart(...)
     *   ->withTotalPrice(...)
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
     * @param CountryCode|value-of<CountryCode> $billingCountry
     * @param Currency|value-of<Currency> $currency
     * @param CurrentBreakup|CurrentBreakupShape $currentBreakup
     * @param list<ProductCart|ProductCartShape> $productCart
     * @param list<DiscountCoverage|DiscountCoverageShape>|null $discountCoverage
     * @param list<DiscountHold|DiscountHoldShape>|null $discountHolds
     * @param list<FuturePayment|FuturePaymentShape>|null $futurePayments
     * @param RecurringBreakup|RecurringBreakupShape|null $recurringBreakup
     * @param list<Subscription|SubscriptionShape>|null $subscriptions
     */
    public static function with(
        CountryCode|string $billingCountry,
        Currency|string $currency,
        CurrentBreakup|array $currentBreakup,
        bool $isByop,
        bool $paymentMethodRequired,
        array $productCart,
        int $totalPrice,
        ?array $discountCoverage = null,
        ?array $discountHolds = null,
        ?array $futurePayments = null,
        ?\DateTimeInterface $nextBillingDate = null,
        RecurringBreakup|array|null $recurringBreakup = null,
        ?array $subscriptions = null,
        ?string $taxIDBusinessName = null,
        ?string $taxIDErrMsg = null,
        ?string $taxIDFormatName = null,
        ?int $totalTax = null,
        ?int $trialAmount = null,
        ?int $trialPeriodDays = null,
    ): self {
        $self = new self;

        $self['billingCountry'] = $billingCountry;
        $self['currency'] = $currency;
        $self['currentBreakup'] = $currentBreakup;
        $self['isByop'] = $isByop;
        $self['paymentMethodRequired'] = $paymentMethodRequired;
        $self['productCart'] = $productCart;
        $self['totalPrice'] = $totalPrice;

        null !== $discountCoverage && $self['discountCoverage'] = $discountCoverage;
        null !== $discountHolds && $self['discountHolds'] = $discountHolds;
        null !== $futurePayments && $self['futurePayments'] = $futurePayments;
        null !== $nextBillingDate && $self['nextBillingDate'] = $nextBillingDate;
        null !== $recurringBreakup && $self['recurringBreakup'] = $recurringBreakup;
        null !== $subscriptions && $self['subscriptions'] = $subscriptions;
        null !== $taxIDBusinessName && $self['taxIDBusinessName'] = $taxIDBusinessName;
        null !== $taxIDErrMsg && $self['taxIDErrMsg'] = $taxIDErrMsg;
        null !== $taxIDFormatName && $self['taxIDFormatName'] = $taxIDFormatName;
        null !== $totalTax && $self['totalTax'] = $totalTax;
        null !== $trialAmount && $self['trialAmount'] = $trialAmount;
        null !== $trialPeriodDays && $self['trialPeriodDays'] = $trialPeriodDays;

        return $self;
    }

    /**
     * Billing country.
     *
     * @param CountryCode|value-of<CountryCode> $billingCountry
     */
    public function withBillingCountry(CountryCode|string $billingCountry): self
    {
        $self = clone $this;
        $self['billingCountry'] = $billingCountry;

        return $self;
    }

    /**
     * Currency in which the calculations were made.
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
     * Breakup of the current payment.
     *
     * @param CurrentBreakup|CurrentBreakupShape $currentBreakup
     */
    public function withCurrentBreakup(
        CurrentBreakup|array $currentBreakup
    ): self {
        $self = clone $this;
        $self['currentBreakup'] = $currentBreakup;

        return $self;
    }

    /**
     * Whether the payment will be routed through the merchant's own
     * processor (BYOP). True when the session's business has a BYOP route
     * configured for the billing country; in that case the quoted amounts
     * exclude Dodo-computed tax because the merchant is MoR and owns tax.
     */
    public function withIsByop(bool $isByop): self
    {
        $self = clone $this;
        $self['isByop'] = $isByop;

        return $self;
    }

    /**
     * False when the customer can confirm this session with no card: a
     * one-time cart whose total due today is 0, or a subscription cart that
     * passes the card-optional gate. True for every other cart.
     */
    public function withPaymentMethodRequired(bool $paymentMethodRequired): self
    {
        $self = clone $this;
        $self['paymentMethodRequired'] = $paymentMethodRequired;

        return $self;
    }

    /**
     * The total product cart.
     *
     * @param list<ProductCart|ProductCartShape> $productCart
     */
    public function withProductCart(array $productCart): self
    {
        $self = clone $this;
        $self['productCart'] = $productCart;

        return $self;
    }

    /**
     * Total calculate price of the product cart.
     */
    public function withTotalPrice(int $totalPrice): self
    {
        $self = clone $this;
        $self['totalPrice'] = $totalPrice;

        return $self;
    }

    /**
     * The lines that each code covers. Absent when the add-on discounts are off.
     *
     * @param list<DiscountCoverage|DiscountCoverageShape>|null $discountCoverage
     */
    public function withDiscountCoverage(?array $discountCoverage): self
    {
        $self = clone $this;
        $self['discountCoverage'] = $discountCoverage;

        return $self;
    }

    /**
     * The codes that reached `usage_limit` only because unpaid payments hold uses of them. A new
     * customer cannot redeem such a code.
     *
     * @param list<DiscountHold|DiscountHoldShape> $discountHolds
     */
    public function withDiscountHolds(array $discountHolds): self
    {
        $self = clone $this;
        $self['discountHolds'] = $discountHolds;

        return $self;
    }

    /**
     * The renewals of the subscription, one item each time a code ends. Empty for a cart of
     * more than one subscription: `subscriptions` gives the renewals of each one. Absent when the
     * add-on discounts are off.
     *
     * @param list<FuturePayment|FuturePaymentShape>|null $futurePayments
     */
    public function withFuturePayments(?array $futurePayments): self
    {
        $self = clone $this;
        $self['futurePayments'] = $futurePayments;

        return $self;
    }

    /**
     * The upcoming billing date for subscriptions, computed relative to now:
     * with a trial it is `now + trial_period_days`, otherwise `now + payment
     * frequency`. `None` for one-time-only carts. This is a preview estimate;
     * the authoritative value is set when the subscription activates.
     * For a cart of more than one subscription, this is the earliest date of the cart.
     * `subscriptions` gives the date of each subscription.
     */
    public function withNextBillingDate(
        ?\DateTimeInterface $nextBillingDate
    ): self {
        $self = clone $this;
        $self['nextBillingDate'] = $nextBillingDate;

        return $self;
    }

    /**
     * Breakup of recurring payments (None for one-time only).
     *
     * @param RecurringBreakup|RecurringBreakupShape|null $recurringBreakup
     */
    public function withRecurringBreakup(
        RecurringBreakup|array|null $recurringBreakup
    ): self {
        $self = clone $this;
        $self['recurringBreakup'] = $recurringBreakup;

        return $self;
    }

    /**
     * One entry for each subscription of a cart that holds more than one. Each
     * subscription renews on its own schedule, so the checkout shows each one here.
     *
     * @param list<Subscription|SubscriptionShape>|null $subscriptions
     */
    public function withSubscriptions(?array $subscriptions): self
    {
        $self = clone $this;
        $self['subscriptions'] = $subscriptions;

        return $self;
    }

    /**
     * Registered business name from the official registry (EU/GB/AU) when found.
     */
    public function withTaxIDBusinessName(?string $taxIDBusinessName): self
    {
        $self = clone $this;
        $self['taxIDBusinessName'] = $taxIDBusinessName;

        return $self;
    }

    /**
     * Error message if tax ID validation failed.
     */
    public function withTaxIDErrMsg(?string $taxIDErrMsg): self
    {
        $self = clone $this;
        $self['taxIDErrMsg'] = $taxIDErrMsg;

        return $self;
    }

    /**
     * The matched tax ID notation (e.g. "VAT Number", "GSTIN") when valid.
     */
    public function withTaxIDFormatName(?string $taxIDFormatName): self
    {
        $self = clone $this;
        $self['taxIDFormatName'] = $taxIDFormatName;

        return $self;
    }

    /**
     * Total tax.
     */
    public function withTotalTax(?int $totalTax): self
    {
        $self = clone $this;
        $self['totalTax'] = $totalTax;

        return $self;
    }

    /**
     * Per-unit trial amount after discounts, in the price currency's minor units
     * (pre-quantity, pre-tax; see `current_breakup` for the taxed total due today).
     * Only present for a paid trial; `None` for a free trial or no trial.
     * Always `None` for a cart of more than one subscription.
     */
    public function withTrialAmount(?int $trialAmount): self
    {
        $self = clone $this;
        $self['trialAmount'] = $trialAmount;

        return $self;
    }

    /**
     * Effective trial duration in days for the subscription line, when
     * there's a trial (free or paid). `None` if no subscription or no trial.
     * Always `None` for a cart of more than one subscription. Read the trial of each
     * subscription from `subscriptions`.
     */
    public function withTrialPeriodDays(?int $trialPeriodDays): self
    {
        $self = clone $this;
        $self['trialPeriodDays'] = $trialPeriodDays;

        return $self;
    }
}
