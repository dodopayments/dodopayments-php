<?php

declare(strict_types=1);

namespace Dodopayments\CheckoutSessions;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\MetadataItem;
use Dodopayments\Payments\AttachExistingCustomer;
use Dodopayments\Payments\NewCustomer;
use Dodopayments\Payments\PaymentMethodTypes;

/**
 * @see Dodopayments\Services\CheckoutSessionsService::preview()
 *
 * @phpstan-import-type CustomerRequestVariants from \Dodopayments\Payments\CustomerRequest
 * @phpstan-import-type MetadataItemVariants from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type ProductItemReqShape from \Dodopayments\CheckoutSessions\ProductItemReq
 * @phpstan-import-type CheckoutSessionBillingAddressShape from \Dodopayments\CheckoutSessions\CheckoutSessionBillingAddress
 * @phpstan-import-type CustomFieldShape from \Dodopayments\CheckoutSessions\CustomField
 * @phpstan-import-type CustomerRequestShape from \Dodopayments\Payments\CustomerRequest
 * @phpstan-import-type CheckoutSessionCustomizationShape from \Dodopayments\CheckoutSessions\CheckoutSessionCustomization
 * @phpstan-import-type CheckoutSessionFlagsShape from \Dodopayments\CheckoutSessions\CheckoutSessionFlags
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type SubscriptionDataShape from \Dodopayments\CheckoutSessions\SubscriptionData
 *
 * @phpstan-type CheckoutSessionPreviewParamsShape = array{
 *   productCart: list<ProductItemReq|ProductItemReqShape>,
 *   locale?: string|null,
 *   allowedPaymentMethodTypes?: list<PaymentMethodTypes|value-of<PaymentMethodTypes>>|null,
 *   billingAddress?: null|CheckoutSessionBillingAddress|CheckoutSessionBillingAddressShape,
 *   billingCurrency?: null|Currency|value-of<Currency>,
 *   cancelURL?: string|null,
 *   confirm?: bool|null,
 *   customFields?: list<CustomField|CustomFieldShape>|null,
 *   customer?: CustomerRequestShape|null,
 *   customerBusinessName?: string|null,
 *   customization?: null|CheckoutSessionCustomization|CheckoutSessionCustomizationShape,
 *   discountCode?: string|null,
 *   discountCodes?: list<string>|null,
 *   featureFlags?: null|CheckoutSessionFlags|CheckoutSessionFlagsShape,
 *   force3DS?: bool|null,
 *   mandateMinAmountInrPaise?: int|null,
 *   metadata?: array<string,MetadataItemShape>|null,
 *   minimalAddress?: bool|null,
 *   paymentMethodID?: string|null,
 *   productCollectionID?: string|null,
 *   returnURL?: string|null,
 *   sessionExpiresInMinutes?: int|null,
 *   shortLink?: bool|null,
 *   showSavedPaymentMethods?: bool|null,
 *   subscriptionData?: null|SubscriptionData|SubscriptionDataShape,
 *   taxID?: string|null,
 * }
 */
final class CheckoutSessionPreviewParams implements BaseModel
{
    /** @use SdkModel<CheckoutSessionPreviewParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The products of the checkout. A cart holds at most 20 of them, one-time and
     * subscription products together. An empty cart is valid for the product-collection
     * flow, where the customer chooses the product later.
     *
     * @var list<ProductItemReq> $productCart
     */
    #[Required('product_cart', list: ProductItemReq::class)]
    public array $productCart;

    /**
     * Shows the translated name, description and unit of the catalog entities in this
     * locale. The value must be a code from `GET /locales`, for example `fr`.
     * A field with no translation, an unknown code, or no code shows the base text.
     *
     * Do not send a text from a localized response back in a create or update request.
     * The base text then changes to the translated text.
     */
    #[Optional]
    public ?string $locale;

    /**
     * Customers will never see payment methods that are not in this list.
     * However, adding a method here does not guarantee customers will see it.
     * Availability still depends on other factors (e.g., customer location, merchant settings).
     *
     * Disclaimar: Always provide 'credit' and 'debit' as a fallback.
     * If all payment methods are unavailable, checkout session will fail.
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
     * Billing address information for the session.
     */
    #[Optional('billing_address', nullable: true)]
    public ?CheckoutSessionBillingAddress $billingAddress;

    /**
     * The currency to charge the customer in.
     *
     * Adaptive pricing must be enabled for the business. The customer then pays in this
     * currency. If you do not set it, the currency comes from the billing country.
     *
     * If adaptive pricing is disabled, the API discards this field. The currency then comes
     * from the product price, or from the billing country.
     *
     * @var value-of<Currency>|null $billingCurrency
     */
    #[Optional('billing_currency', enum: Currency::class, nullable: true)]
    public ?string $billingCurrency;

    /**
     * The URL to redirect the customer if they cancel or go back from the checkout.
     * If not provided, the back button will not be displayed.
     */
    #[Optional('cancel_url', nullable: true)]
    public ?string $cancelURL;

    /**
     * If confirm is true, all the details will be finalized. If required data is missing, an API error is thrown.
     */
    #[Optional]
    public ?bool $confirm;

    /**
     * Custom fields to collect from customer during checkout (max 5 fields).
     *
     * @var list<CustomField>|null $customFields
     */
    #[Optional('custom_fields', list: CustomField::class, nullable: true)]
    public ?array $customFields;

    /**
     * Customer details for the session.
     *
     * @var CustomerRequestVariants|array<string,mixed>|null $customer
     */
    #[Optional(nullable: true)]
    public AttachExistingCustomer|NewCustomer|array|null $customer;

    /**
     * Optional business / legal name associated with the tax id. When provided
     * together with a valid tax id for a B2B purchase, this name is rendered
     * on the invoice instead of the customer's personal name.
     */
    #[Optional('customer_business_name', nullable: true)]
    public ?string $customerBusinessName;

    /**
     * Customization for the checkout session page.
     */
    #[Optional]
    public ?CheckoutSessionCustomization $customization;

    /**
     * @deprecated Use `discount_id` instead.
     *
     * DEPRECATED: Use discount_codes instead. Cannot be used together with discount_codes.
     */
    #[Optional('discount_code', nullable: true)]
    public ?string $discountCode;

    /**
     * Stacked discount codes to apply, in order. Max 20.
     * Cannot be used together with discount_code.
     *
     * @var list<string>|null $discountCodes
     */
    #[Optional('discount_codes', list: 'string', nullable: true)]
    public ?array $discountCodes;

    #[Optional('feature_flags')]
    public ?CheckoutSessionFlags $featureFlags;

    /**
     * Override merchant default 3DS behaviour for this session.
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
     * Additional metadata associated with the payment. Defaults to empty if not provided.
     *
     * @var array<string,MetadataItemVariants>|null $metadata
     */
    #[Optional(map: MetadataItem::class, nullable: true)]
    public ?array $metadata;

    /**
     * If true, only zipcode is required when confirm is true; other address fields remain optional.
     *
     * Default is true when the session uses the single-page flow. Otherwise, default is false.
     */
    #[Optional('minimal_address', nullable: true)]
    public ?bool $minimalAddress;

    /**
     * Optional payment method ID to use for this checkout session.
     * Only allowed when `confirm` is true.
     * If provided, existing customer id must also be provided.
     */
    #[Optional('payment_method_id', nullable: true)]
    public ?string $paymentMethodID;

    /**
     * Product collection ID for collection-based checkout flow.
     */
    #[Optional('product_collection_id', nullable: true)]
    public ?string $productCollectionID;

    /**
     * The url to redirect after payment failure or success.
     */
    #[Optional('return_url', nullable: true)]
    public ?string $returnURL;

    /**
     * The time in minutes from creation until the checkout session expires.
     * The minimum is 15 and the maximum is 1440 (24 hours). The default is 1440.
     * Omit this field when `confirm` is true. It does not change the payment deadline.
     * A payment can finish after `checkout_session.expired`. Always treat `payment.succeeded` as proof of payment.
     */
    #[Optional('session_expires_in_minutes', nullable: true)]
    public ?int $sessionExpiresInMinutes;

    /**
     * If true, returns a shortened checkout URL.
     * Defaults to false if not specified.
     */
    #[Optional('short_link')]
    public ?bool $shortLink;

    /**
     * Display saved payment methods of a returning customer False by default.
     */
    #[Optional('show_saved_payment_methods')]
    public ?bool $showSavedPaymentMethods;

    #[Optional('subscription_data', nullable: true)]
    public ?SubscriptionData $subscriptionData;

    /**
     * Tax ID for the customer (e.g. VAT number). Requires billing_address with country.
     */
    #[Optional('tax_id', nullable: true)]
    public ?string $taxID;

    /**
     * `new CheckoutSessionPreviewParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CheckoutSessionPreviewParams::with(productCart: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CheckoutSessionPreviewParams)->withProductCart(...)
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
     * @param list<ProductItemReq|ProductItemReqShape> $productCart
     * @param list<PaymentMethodTypes|value-of<PaymentMethodTypes>>|null $allowedPaymentMethodTypes
     * @param CheckoutSessionBillingAddress|CheckoutSessionBillingAddressShape|null $billingAddress
     * @param Currency|value-of<Currency>|null $billingCurrency
     * @param list<CustomField|CustomFieldShape>|null $customFields
     * @param CustomerRequestShape|null $customer
     * @param CheckoutSessionCustomization|CheckoutSessionCustomizationShape|null $customization
     * @param list<string>|null $discountCodes
     * @param CheckoutSessionFlags|CheckoutSessionFlagsShape|null $featureFlags
     * @param array<string,MetadataItemShape>|null $metadata
     * @param SubscriptionData|SubscriptionDataShape|null $subscriptionData
     */
    public static function with(
        array $productCart,
        ?string $locale = null,
        ?array $allowedPaymentMethodTypes = null,
        CheckoutSessionBillingAddress|array|null $billingAddress = null,
        Currency|string|null $billingCurrency = null,
        ?string $cancelURL = null,
        ?bool $confirm = null,
        ?array $customFields = null,
        AttachExistingCustomer|array|NewCustomer|null $customer = null,
        ?string $customerBusinessName = null,
        CheckoutSessionCustomization|array|null $customization = null,
        ?string $discountCode = null,
        ?array $discountCodes = null,
        CheckoutSessionFlags|array|null $featureFlags = null,
        ?bool $force3DS = null,
        ?int $mandateMinAmountInrPaise = null,
        ?array $metadata = null,
        ?bool $minimalAddress = null,
        ?string $paymentMethodID = null,
        ?string $productCollectionID = null,
        ?string $returnURL = null,
        ?int $sessionExpiresInMinutes = null,
        ?bool $shortLink = null,
        ?bool $showSavedPaymentMethods = null,
        SubscriptionData|array|null $subscriptionData = null,
        ?string $taxID = null,
    ): self {
        $self = new self;

        $self['productCart'] = $productCart;

        null !== $locale && $self['locale'] = $locale;
        null !== $allowedPaymentMethodTypes && $self['allowedPaymentMethodTypes'] = $allowedPaymentMethodTypes;
        null !== $billingAddress && $self['billingAddress'] = $billingAddress;
        null !== $billingCurrency && $self['billingCurrency'] = $billingCurrency;
        null !== $cancelURL && $self['cancelURL'] = $cancelURL;
        null !== $confirm && $self['confirm'] = $confirm;
        null !== $customFields && $self['customFields'] = $customFields;
        null !== $customer && $self['customer'] = $customer;
        null !== $customerBusinessName && $self['customerBusinessName'] = $customerBusinessName;
        null !== $customization && $self['customization'] = $customization;
        null !== $discountCode && $self['discountCode'] = $discountCode;
        null !== $discountCodes && $self['discountCodes'] = $discountCodes;
        null !== $featureFlags && $self['featureFlags'] = $featureFlags;
        null !== $force3DS && $self['force3DS'] = $force3DS;
        null !== $mandateMinAmountInrPaise && $self['mandateMinAmountInrPaise'] = $mandateMinAmountInrPaise;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $minimalAddress && $self['minimalAddress'] = $minimalAddress;
        null !== $paymentMethodID && $self['paymentMethodID'] = $paymentMethodID;
        null !== $productCollectionID && $self['productCollectionID'] = $productCollectionID;
        null !== $returnURL && $self['returnURL'] = $returnURL;
        null !== $sessionExpiresInMinutes && $self['sessionExpiresInMinutes'] = $sessionExpiresInMinutes;
        null !== $shortLink && $self['shortLink'] = $shortLink;
        null !== $showSavedPaymentMethods && $self['showSavedPaymentMethods'] = $showSavedPaymentMethods;
        null !== $subscriptionData && $self['subscriptionData'] = $subscriptionData;
        null !== $taxID && $self['taxID'] = $taxID;

        return $self;
    }

    /**
     * The products of the checkout. A cart holds at most 20 of them, one-time and
     * subscription products together. An empty cart is valid for the product-collection
     * flow, where the customer chooses the product later.
     *
     * @param list<ProductItemReq|ProductItemReqShape> $productCart
     */
    public function withProductCart(array $productCart): self
    {
        $self = clone $this;
        $self['productCart'] = $productCart;

        return $self;
    }

    /**
     * Shows the translated name, description and unit of the catalog entities in this
     * locale. The value must be a code from `GET /locales`, for example `fr`.
     * A field with no translation, an unknown code, or no code shows the base text.
     *
     * Do not send a text from a localized response back in a create or update request.
     * The base text then changes to the translated text.
     */
    public function withLocale(string $locale): self
    {
        $self = clone $this;
        $self['locale'] = $locale;

        return $self;
    }

    /**
     * Customers will never see payment methods that are not in this list.
     * However, adding a method here does not guarantee customers will see it.
     * Availability still depends on other factors (e.g., customer location, merchant settings).
     *
     * Disclaimar: Always provide 'credit' and 'debit' as a fallback.
     * If all payment methods are unavailable, checkout session will fail.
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
     * Billing address information for the session.
     *
     * @param CheckoutSessionBillingAddress|CheckoutSessionBillingAddressShape|null $billingAddress
     */
    public function withBillingAddress(
        CheckoutSessionBillingAddress|array|null $billingAddress
    ): self {
        $self = clone $this;
        $self['billingAddress'] = $billingAddress;

        return $self;
    }

    /**
     * The currency to charge the customer in.
     *
     * Adaptive pricing must be enabled for the business. The customer then pays in this
     * currency. If you do not set it, the currency comes from the billing country.
     *
     * If adaptive pricing is disabled, the API discards this field. The currency then comes
     * from the product price, or from the billing country.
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
     * The URL to redirect the customer if they cancel or go back from the checkout.
     * If not provided, the back button will not be displayed.
     */
    public function withCancelURL(?string $cancelURL): self
    {
        $self = clone $this;
        $self['cancelURL'] = $cancelURL;

        return $self;
    }

    /**
     * If confirm is true, all the details will be finalized. If required data is missing, an API error is thrown.
     */
    public function withConfirm(bool $confirm): self
    {
        $self = clone $this;
        $self['confirm'] = $confirm;

        return $self;
    }

    /**
     * Custom fields to collect from customer during checkout (max 5 fields).
     *
     * @param list<CustomField|CustomFieldShape>|null $customFields
     */
    public function withCustomFields(?array $customFields): self
    {
        $self = clone $this;
        $self['customFields'] = $customFields;

        return $self;
    }

    /**
     * Customer details for the session.
     *
     * @param CustomerRequestShape|null $customer
     */
    public function withCustomer(
        AttachExistingCustomer|array|NewCustomer|null $customer
    ): self {
        $self = clone $this;
        $self['customer'] = $customer;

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
     * Customization for the checkout session page.
     *
     * @param CheckoutSessionCustomization|CheckoutSessionCustomizationShape $customization
     */
    public function withCustomization(
        CheckoutSessionCustomization|array $customization
    ): self {
        $self = clone $this;
        $self['customization'] = $customization;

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
     * Stacked discount codes to apply, in order. Max 20.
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
     * @param CheckoutSessionFlags|CheckoutSessionFlagsShape $featureFlags
     */
    public function withFeatureFlags(
        CheckoutSessionFlags|array $featureFlags
    ): self {
        $self = clone $this;
        $self['featureFlags'] = $featureFlags;

        return $self;
    }

    /**
     * Override merchant default 3DS behaviour for this session.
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
     * Additional metadata associated with the payment. Defaults to empty if not provided.
     *
     * @param array<string,MetadataItemShape>|null $metadata
     */
    public function withMetadata(?array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * If true, only zipcode is required when confirm is true; other address fields remain optional.
     *
     * Default is true when the session uses the single-page flow. Otherwise, default is false.
     */
    public function withMinimalAddress(?bool $minimalAddress): self
    {
        $self = clone $this;
        $self['minimalAddress'] = $minimalAddress;

        return $self;
    }

    /**
     * Optional payment method ID to use for this checkout session.
     * Only allowed when `confirm` is true.
     * If provided, existing customer id must also be provided.
     */
    public function withPaymentMethodID(?string $paymentMethodID): self
    {
        $self = clone $this;
        $self['paymentMethodID'] = $paymentMethodID;

        return $self;
    }

    /**
     * Product collection ID for collection-based checkout flow.
     */
    public function withProductCollectionID(?string $productCollectionID): self
    {
        $self = clone $this;
        $self['productCollectionID'] = $productCollectionID;

        return $self;
    }

    /**
     * The url to redirect after payment failure or success.
     */
    public function withReturnURL(?string $returnURL): self
    {
        $self = clone $this;
        $self['returnURL'] = $returnURL;

        return $self;
    }

    /**
     * The time in minutes from creation until the checkout session expires.
     * The minimum is 15 and the maximum is 1440 (24 hours). The default is 1440.
     * Omit this field when `confirm` is true. It does not change the payment deadline.
     * A payment can finish after `checkout_session.expired`. Always treat `payment.succeeded` as proof of payment.
     */
    public function withSessionExpiresInMinutes(
        ?int $sessionExpiresInMinutes
    ): self {
        $self = clone $this;
        $self['sessionExpiresInMinutes'] = $sessionExpiresInMinutes;

        return $self;
    }

    /**
     * If true, returns a shortened checkout URL.
     * Defaults to false if not specified.
     */
    public function withShortLink(bool $shortLink): self
    {
        $self = clone $this;
        $self['shortLink'] = $shortLink;

        return $self;
    }

    /**
     * Display saved payment methods of a returning customer False by default.
     */
    public function withShowSavedPaymentMethods(
        bool $showSavedPaymentMethods
    ): self {
        $self = clone $this;
        $self['showSavedPaymentMethods'] = $showSavedPaymentMethods;

        return $self;
    }

    /**
     * @param SubscriptionData|SubscriptionDataShape|null $subscriptionData
     */
    public function withSubscriptionData(
        SubscriptionData|array|null $subscriptionData
    ): self {
        $self = clone $this;
        $self['subscriptionData'] = $subscriptionData;

        return $self;
    }

    /**
     * Tax ID for the customer (e.g. VAT number). Requires billing_address with country.
     */
    public function withTaxID(?string $taxID): self
    {
        $self = clone $this;
        $self['taxID'] = $taxID;

        return $self;
    }
}
