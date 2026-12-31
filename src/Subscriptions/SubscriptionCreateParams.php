<?php

declare(strict_types=1);

namespace Dodopayments\Subscriptions;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\MetadataItem;
use Dodopayments\Payments\AttachExistingCustomer;
use Dodopayments\Payments\BillingAddress;
use Dodopayments\Payments\NewCustomer;
use Dodopayments\Payments\OneTimeProductCartItem;
use Dodopayments\Payments\PaymentMethodTypes;

/**
 * @deprecated
 * @see Dodopayments\Services\SubscriptionsService::create()
 *
 * @phpstan-import-type CustomerRequestVariants from \Dodopayments\Payments\CustomerRequest
 * @phpstan-import-type MetadataItemVariants from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type BillingAddressShape from \Dodopayments\Payments\BillingAddress
 * @phpstan-import-type CustomerRequestShape from \Dodopayments\Payments\CustomerRequest
 * @phpstan-import-type AttachAddonShape from \Dodopayments\Subscriptions\AttachAddon
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type OnDemandSubscriptionShape from \Dodopayments\Subscriptions\OnDemandSubscription
 * @phpstan-import-type OneTimeProductCartItemShape from \Dodopayments\Payments\OneTimeProductCartItem
 *
 * @phpstan-type SubscriptionCreateParamsShape = array{
 *   billing: BillingAddress|BillingAddressShape,
 *   customer: CustomerRequestShape,
 *   productID: string,
 *   quantity: int,
 *   addons?: list<AttachAddon|AttachAddonShape>|null,
 *   allowUpsell?: bool|null,
 *   allowedPaymentMethodTypes?: list<PaymentMethodTypes|value-of<PaymentMethodTypes>>|null,
 *   billingCurrency?: null|Currency|value-of<Currency>,
 *   customerBusinessName?: string|null,
 *   discountCode?: string|null,
 *   discountCodes?: list<string>|null,
 *   force3DS?: bool|null,
 *   mandateMinAmountInrPaise?: int|null,
 *   metadata?: array<string,MetadataItemShape>|null,
 *   onDemand?: null|OnDemandSubscription|OnDemandSubscriptionShape,
 *   oneTimeProductCart?: list<OneTimeProductCartItem|OneTimeProductCartItemShape>|null,
 *   paymentLink?: bool|null,
 *   paymentMethodID?: string|null,
 *   redirectImmediately?: bool|null,
 *   requirePhoneNumber?: bool|null,
 *   returnURL?: string|null,
 *   shortLink?: bool|null,
 *   showSavedPaymentMethods?: bool|null,
 *   taxID?: string|null,
 *   trialPeriodDays?: int|null,
 * }
 */
final class SubscriptionCreateParams implements BaseModel
{
    /** @use SdkModel<SubscriptionCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Billing address information for the subscription.
     */
    #[Required]
    public BillingAddress $billing;

    /**
     * Customer details for the subscription.
     *
     * @var CustomerRequestVariants $customer
     */
    #[Required]
    public AttachExistingCustomer|NewCustomer $customer;

    /**
     * Unique identifier of the product to subscribe to.
     */
    #[Required('product_id')]
    public string $productID;

    /**
     * Number of units to subscribe for. Must be at least 1.
     */
    #[Required]
    public int $quantity;

    /**
     * Attach addons to this subscription.
     *
     * @var list<AttachAddon>|null $addons
     */
    #[Optional(list: AttachAddon::class, nullable: true)]
    public ?array $addons;

    /**
     * If false, the customer gets no upsell offers after this purchase. The offers come from the
     * live upsell funnel of a product in the cart. You must also set `payment_link` to true.
     *
     * Default is true
     */
    #[Optional('allow_upsell', nullable: true)]
    public ?bool $allowUpsell;

    /**
     * List of payment methods allowed during checkout.
     *
     * Customers will **never** see payment methods that are **not** in this list.
     * However, adding a method here **does not guarantee** customers will see it.
     * Availability still depends on other factors (e.g., customer location, merchant settings).
     *
     * @var list<value-of<PaymentMethodTypes>>|null $allowedPaymentMethodTypes
     */
    #[Optional(
        'allowed_payment_method_types',
        list: PaymentMethodTypes::class,
        nullable: true,
    )]
    public ?array $allowedPaymentMethodTypes;

    /**
     * Fix the currency in which the end customer is billed.
     * If Dodo Payments cannot support that currency for this transaction, it will not proceed.
     *
     * @var value-of<Currency>|null $billingCurrency
     */
    #[Optional('billing_currency', enum: Currency::class, nullable: true)]
    public ?string $billingCurrency;

    /**
     * Optional business / legal name associated with the tax id. When provided
     * together with a valid tax id for a B2B purchase, this name is rendered
     * on the invoice instead of the customer's personal name.
     */
    #[Optional('customer_business_name', nullable: true)]
    public ?string $customerBusinessName;

    /**
     * @deprecated Use `discount_id` instead.
     *
     * DEPRECATED: Use discount_codes instead. Cannot be used together with discount_codes.
     */
    #[Optional('discount_code', nullable: true)]
    public ?string $discountCode;

    /**
     * Stacked discount codes to apply, in order of application. Max 20.
     * Cannot be used together with discount_code.
     *
     * @var list<string>|null $discountCodes
     */
    #[Optional('discount_codes', list: 'string', nullable: true)]
    public ?array $discountCodes;

    /**
     * Override merchant default 3DS behaviour for this subscription.
     */
    #[Optional('force_3ds', nullable: true)]
    public ?bool $force3DS;

    /**
     * Override the merchant-level mandate floor (in INR paise) for INR
     * e-mandates on Indian-card recurring payments. The mandate amount sent to
     * the processor is `max(this_floor, actual_billing_amount)`, so this is
     * effectively the customer-facing authorization ceiling whenever billing is
     * lower. When unset, the merchant setting applies; when that's also unset,
     * the system default of ₹15,000 applies.
     */
    #[Optional('mandate_min_amount_inr_paise', nullable: true)]
    public ?int $mandateMinAmountInrPaise;

    /**
     * Additional metadata for the subscription
     * Defaults to empty if not specified.
     *
     * @var array<string,MetadataItemVariants>|null $metadata
     */
    #[Optional(map: MetadataItem::class)]
    public ?array $metadata;

    #[Optional('on_demand', nullable: true)]
    public ?OnDemandSubscription $onDemand;

    /**
     * List of one time products that will be bundled with the first payment for this subscription.
     *
     * @var list<OneTimeProductCartItem>|null $oneTimeProductCart
     */
    #[Optional(
        'one_time_product_cart',
        list: OneTimeProductCartItem::class,
        nullable: true
    )]
    public ?array $oneTimeProductCart;

    /**
     * If true, generates a payment link.
     * Defaults to false if not specified.
     */
    #[Optional('payment_link', nullable: true)]
    public ?bool $paymentLink;

    /**
     * Optional payment method ID to use for this subscription.
     * If provided, customer_id must also be provided (via AttachExistingCustomer).
     * The payment method will be validated for eligibility with the subscription's currency.
     */
    #[Optional('payment_method_id', nullable: true)]
    public ?string $paymentMethodID;

    /**
     * If true, redirects the customer immediately after payment completion
     * False by default.
     */
    #[Optional('redirect_immediately')]
    public ?bool $redirectImmediately;

    /**
     * If true, the customer's phone number is required to create this subscription.
     * Typically set alongside `payment_link=true` so merchants can enforce phone
     * collection on the hosted payment page. Defaults to false.
     */
    #[Optional('require_phone_number')]
    public ?bool $requirePhoneNumber;

    /**
     * Optional URL to redirect after successful subscription creation.
     */
    #[Optional('return_url', nullable: true)]
    public ?string $returnURL;

    /**
     * If true, returns a shortened payment link.
     * Defaults to false if not specified.
     */
    #[Optional('short_link', nullable: true)]
    public ?bool $shortLink;

    /**
     * Display saved payment methods of a returning customer
     * False by default.
     */
    #[Optional('show_saved_payment_methods')]
    public ?bool $showSavedPaymentMethods;

    /**
     * Tax ID in case the payment is B2B. If tax id validation fails the payment creation will fail.
     */
    #[Optional('tax_id', nullable: true)]
    public ?string $taxID;

    /**
     * Optional trial period in days
     * If specified, this value overrides the trial period set in the product's price
     * Must be between 0 and 10000 days.
     */
    #[Optional('trial_period_days', nullable: true)]
    public ?int $trialPeriodDays;

    /**
     * `new SubscriptionCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SubscriptionCreateParams::with(
     *   billing: ..., customer: ..., productID: ..., quantity: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SubscriptionCreateParams)
     *   ->withBilling(...)
     *   ->withCustomer(...)
     *   ->withProductID(...)
     *   ->withQuantity(...)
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
     * @param CustomerRequestShape $customer
     * @param list<AttachAddon|AttachAddonShape>|null $addons
     * @param list<PaymentMethodTypes|value-of<PaymentMethodTypes>>|null $allowedPaymentMethodTypes
     * @param Currency|value-of<Currency>|null $billingCurrency
     * @param list<string>|null $discountCodes
     * @param array<string,MetadataItemShape>|null $metadata
     * @param OnDemandSubscription|OnDemandSubscriptionShape|null $onDemand
     * @param list<OneTimeProductCartItem|OneTimeProductCartItemShape>|null $oneTimeProductCart
     */
    public static function with(
        BillingAddress|array $billing,
        AttachExistingCustomer|array|NewCustomer $customer,
        string $productID,
        int $quantity,
        ?array $addons = null,
        ?bool $allowUpsell = null,
        ?array $allowedPaymentMethodTypes = null,
        Currency|string|null $billingCurrency = null,
        ?string $customerBusinessName = null,
        ?string $discountCode = null,
        ?array $discountCodes = null,
        ?bool $force3DS = null,
        ?int $mandateMinAmountInrPaise = null,
        ?array $metadata = null,
        OnDemandSubscription|array|null $onDemand = null,
        ?array $oneTimeProductCart = null,
        ?bool $paymentLink = null,
        ?string $paymentMethodID = null,
        ?bool $redirectImmediately = null,
        ?bool $requirePhoneNumber = null,
        ?string $returnURL = null,
        ?bool $shortLink = null,
        ?bool $showSavedPaymentMethods = null,
        ?string $taxID = null,
        ?int $trialPeriodDays = null,
    ): self {
        $self = new self;

        $self['billing'] = $billing;
        $self['customer'] = $customer;
        $self['productID'] = $productID;
        $self['quantity'] = $quantity;

        null !== $addons && $self['addons'] = $addons;
        null !== $allowUpsell && $self['allowUpsell'] = $allowUpsell;
        null !== $allowedPaymentMethodTypes && $self['allowedPaymentMethodTypes'] = $allowedPaymentMethodTypes;
        null !== $billingCurrency && $self['billingCurrency'] = $billingCurrency;
        null !== $customerBusinessName && $self['customerBusinessName'] = $customerBusinessName;
        null !== $discountCode && $self['discountCode'] = $discountCode;
        null !== $discountCodes && $self['discountCodes'] = $discountCodes;
        null !== $force3DS && $self['force3DS'] = $force3DS;
        null !== $mandateMinAmountInrPaise && $self['mandateMinAmountInrPaise'] = $mandateMinAmountInrPaise;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $onDemand && $self['onDemand'] = $onDemand;
        null !== $oneTimeProductCart && $self['oneTimeProductCart'] = $oneTimeProductCart;
        null !== $paymentLink && $self['paymentLink'] = $paymentLink;
        null !== $paymentMethodID && $self['paymentMethodID'] = $paymentMethodID;
        null !== $redirectImmediately && $self['redirectImmediately'] = $redirectImmediately;
        null !== $requirePhoneNumber && $self['requirePhoneNumber'] = $requirePhoneNumber;
        null !== $returnURL && $self['returnURL'] = $returnURL;
        null !== $shortLink && $self['shortLink'] = $shortLink;
        null !== $showSavedPaymentMethods && $self['showSavedPaymentMethods'] = $showSavedPaymentMethods;
        null !== $taxID && $self['taxID'] = $taxID;
        null !== $trialPeriodDays && $self['trialPeriodDays'] = $trialPeriodDays;

        return $self;
    }

    /**
     * Billing address information for the subscription.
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
     * Customer details for the subscription.
     *
     * @param CustomerRequestShape $customer
     */
    public function withCustomer(
        AttachExistingCustomer|array|NewCustomer $customer
    ): self {
        $self = clone $this;
        $self['customer'] = $customer;

        return $self;
    }

    /**
     * Unique identifier of the product to subscribe to.
     */
    public function withProductID(string $productID): self
    {
        $self = clone $this;
        $self['productID'] = $productID;

        return $self;
    }

    /**
     * Number of units to subscribe for. Must be at least 1.
     */
    public function withQuantity(int $quantity): self
    {
        $self = clone $this;
        $self['quantity'] = $quantity;

        return $self;
    }

    /**
     * Attach addons to this subscription.
     *
     * @param list<AttachAddon|AttachAddonShape>|null $addons
     */
    public function withAddons(?array $addons): self
    {
        $self = clone $this;
        $self['addons'] = $addons;

        return $self;
    }

    /**
     * If false, the customer gets no upsell offers after this purchase. The offers come from the
     * live upsell funnel of a product in the cart. You must also set `payment_link` to true.
     *
     * Default is true
     */
    public function withAllowUpsell(?bool $allowUpsell): self
    {
        $self = clone $this;
        $self['allowUpsell'] = $allowUpsell;

        return $self;
    }

    /**
     * List of payment methods allowed during checkout.
     *
     * Customers will **never** see payment methods that are **not** in this list.
     * However, adding a method here **does not guarantee** customers will see it.
     * Availability still depends on other factors (e.g., customer location, merchant settings).
     *
     * @param list<PaymentMethodTypes|value-of<PaymentMethodTypes>>|null $allowedPaymentMethodTypes
     */
    public function withAllowedPaymentMethodTypes(
        ?array $allowedPaymentMethodTypes
    ): self {
        $self = clone $this;
        $self['allowedPaymentMethodTypes'] = $allowedPaymentMethodTypes;

        return $self;
    }

    /**
     * Fix the currency in which the end customer is billed.
     * If Dodo Payments cannot support that currency for this transaction, it will not proceed.
     *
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
     * Optional business / legal name associated with the tax id. When provided
     * together with a valid tax id for a B2B purchase, this name is rendered
     * on the invoice instead of the customer's personal name.
     */
    public function withCustomerBusinessName(
        ?string $customerBusinessName
    ): self {
        $self = clone $this;
        $self['customerBusinessName'] = $customerBusinessName;

        return $self;
    }

    /**
     * DEPRECATED: Use discount_codes instead. Cannot be used together with discount_codes.
     */
    public function withDiscountCode(?string $discountCode): self
    {
        $self = clone $this;
        $self['discountCode'] = $discountCode;

        return $self;
    }

    /**
     * Stacked discount codes to apply, in order of application. Max 20.
     * Cannot be used together with discount_code.
     *
     * @param list<string>|null $discountCodes
     */
    public function withDiscountCodes(?array $discountCodes): self
    {
        $self = clone $this;
        $self['discountCodes'] = $discountCodes;

        return $self;
    }

    /**
     * Override merchant default 3DS behaviour for this subscription.
     */
    public function withForce3Ds(?bool $force3DS): self
    {
        $self = clone $this;
        $self['force3DS'] = $force3DS;

        return $self;
    }

    /**
     * Override the merchant-level mandate floor (in INR paise) for INR
     * e-mandates on Indian-card recurring payments. The mandate amount sent to
     * the processor is `max(this_floor, actual_billing_amount)`, so this is
     * effectively the customer-facing authorization ceiling whenever billing is
     * lower. When unset, the merchant setting applies; when that's also unset,
     * the system default of ₹15,000 applies.
     */
    public function withMandateMinAmountInrPaise(
        ?int $mandateMinAmountInrPaise
    ): self {
        $self = clone $this;
        $self['mandateMinAmountInrPaise'] = $mandateMinAmountInrPaise;

        return $self;
    }

    /**
     * Additional metadata for the subscription
     * Defaults to empty if not specified.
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
     * @param OnDemandSubscription|OnDemandSubscriptionShape|null $onDemand
     */
    public function withOnDemand(
        OnDemandSubscription|array|null $onDemand
    ): self {
        $self = clone $this;
        $self['onDemand'] = $onDemand;

        return $self;
    }

    /**
     * List of one time products that will be bundled with the first payment for this subscription.
     *
     * @param list<OneTimeProductCartItem|OneTimeProductCartItemShape>|null $oneTimeProductCart
     */
    public function withOneTimeProductCart(?array $oneTimeProductCart): self
    {
        $self = clone $this;
        $self['oneTimeProductCart'] = $oneTimeProductCart;

        return $self;
    }

    /**
     * If true, generates a payment link.
     * Defaults to false if not specified.
     */
    public function withPaymentLink(?bool $paymentLink): self
    {
        $self = clone $this;
        $self['paymentLink'] = $paymentLink;

        return $self;
    }

    /**
     * Optional payment method ID to use for this subscription.
     * If provided, customer_id must also be provided (via AttachExistingCustomer).
     * The payment method will be validated for eligibility with the subscription's currency.
     */
    public function withPaymentMethodID(?string $paymentMethodID): self
    {
        $self = clone $this;
        $self['paymentMethodID'] = $paymentMethodID;

        return $self;
    }

    /**
     * If true, redirects the customer immediately after payment completion
     * False by default.
     */
    public function withRedirectImmediately(bool $redirectImmediately): self
    {
        $self = clone $this;
        $self['redirectImmediately'] = $redirectImmediately;

        return $self;
    }

    /**
     * If true, the customer's phone number is required to create this subscription.
     * Typically set alongside `payment_link=true` so merchants can enforce phone
     * collection on the hosted payment page. Defaults to false.
     */
    public function withRequirePhoneNumber(bool $requirePhoneNumber): self
    {
        $self = clone $this;
        $self['requirePhoneNumber'] = $requirePhoneNumber;

        return $self;
    }

    /**
     * Optional URL to redirect after successful subscription creation.
     */
    public function withReturnURL(?string $returnURL): self
    {
        $self = clone $this;
        $self['returnURL'] = $returnURL;

        return $self;
    }

    /**
     * If true, returns a shortened payment link.
     * Defaults to false if not specified.
     */
    public function withShortLink(?bool $shortLink): self
    {
        $self = clone $this;
        $self['shortLink'] = $shortLink;

        return $self;
    }

    /**
     * Display saved payment methods of a returning customer
     * False by default.
     */
    public function withShowSavedPaymentMethods(
        bool $showSavedPaymentMethods
    ): self {
        $self = clone $this;
        $self['showSavedPaymentMethods'] = $showSavedPaymentMethods;

        return $self;
    }

    /**
     * Tax ID in case the payment is B2B. If tax id validation fails the payment creation will fail.
     */
    public function withTaxID(?string $taxID): self
    {
        $self = clone $this;
        $self['taxID'] = $taxID;

        return $self;
    }

    /**
     * Optional trial period in days
     * If specified, this value overrides the trial period set in the product's price
     * Must be between 0 and 10000 days.
     */
    public function withTrialPeriodDays(?int $trialPeriodDays): self
    {
        $self = clone $this;
        $self['trialPeriodDays'] = $trialPeriodDays;

        return $self;
    }
}
