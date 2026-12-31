<?php

declare(strict_types=1);

namespace Dodopayments\Payments;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Disputes\DisputeStatus;
use Dodopayments\Misc\CountryCode;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\MetadataItem;
use Dodopayments\Payments\PaymentListResponse\PaymentProvider;

/**
 * @phpstan-import-type MetadataItemVariants from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type CustomerLimitedDetailsShape from \Dodopayments\Payments\CustomerLimitedDetails
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type SubscriptionServicePeriodShape from \Dodopayments\Payments\SubscriptionServicePeriod
 *
 * @phpstan-type PaymentListResponseShape = array{
 *   billingCountry: CountryCode|value-of<CountryCode>,
 *   brandID: string,
 *   createdAt: \DateTimeInterface,
 *   currency: Currency|value-of<Currency>,
 *   customer: CustomerLimitedDetails|CustomerLimitedDetailsShape,
 *   digitalProductsDelivered: bool,
 *   hasLicenseKey: bool,
 *   includesUsage: bool,
 *   isMultiSubscription: bool,
 *   metadata: array<string,MetadataItemShape>,
 *   paymentID: string,
 *   paymentProvider: PaymentProvider|value-of<PaymentProvider>,
 *   retryAttempt: int,
 *   servicePeriods: list<SubscriptionServicePeriod|SubscriptionServicePeriodShape>,
 *   subscriptionIDs: list<string>,
 *   totalAmount: int,
 *   cardExpMonth?: string|null,
 *   cardExpYear?: string|null,
 *   cardLastFour?: string|null,
 *   cardNetwork?: string|null,
 *   cardType?: string|null,
 *   chargeType?: null|ChargeType|value-of<ChargeType>,
 *   checkoutSessionID?: string|null,
 *   disputeStatus?: null|DisputeStatus|value-of<DisputeStatus>,
 *   invoiceID?: string|null,
 *   invoiceURL?: string|null,
 *   paymentMethod?: string|null,
 *   paymentMethodType?: string|null,
 *   refundStatus?: null|PaymentRefundStatus|value-of<PaymentRefundStatus>,
 *   status?: null|IntentStatus|value-of<IntentStatus>,
 *   subscriptionID?: string|null,
 *   threeDSFlow?: null|ThreeDSFlow|value-of<ThreeDSFlow>,
 *   threeDSStatus?: null|ThreeDSStatus|value-of<ThreeDSStatus>,
 *   threeDSVersion?: string|null,
 *   upsellJourneyID?: string|null,
 * }
 */
final class PaymentListResponse implements BaseModel
{
    /** @use SdkModel<PaymentListResponseShape> */
    use SdkModel;

    /**
     * The country of the billing address of the payment.
     *
     * @var value-of<CountryCode> $billingCountry
     */
    #[Required('billing_country', enum: CountryCode::class)]
    public string $billingCountry;

    #[Required('brand_id')]
    public string $brandID;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /** @var value-of<Currency> $currency */
    #[Required(enum: Currency::class)]
    public string $currency;

    #[Required]
    public CustomerLimitedDetails $customer;

    #[Required('digital_products_delivered')]
    public bool $digitalProductsDelivered;

    #[Required('has_license_key')]
    public bool $hasLicenseKey;

    /**
     * True when this payment also bills metered usage or credit overage. The usage is
     * for the billing cycle before the service period, not for the service period.
     * The value is set for each payment status. It is false when `charge_type` is null.
     */
    #[Required('includes_usage')]
    public bool $includesUsage;

    /**
     * True when one payment starts more than one subscription. Read this field
     * to find the payment type. Do not read the length of `subscription_ids`.
     * Do not read `subscription_id` for null.
     */
    #[Required('is_multi_subscription')]
    public bool $isMultiSubscription;

    /**
     * Arbitrary key-value metadata. Values can be string, integer, number, or boolean.
     *
     * @var array<string,MetadataItemVariants> $metadata
     */
    #[Required(map: MetadataItem::class)]
    public array $metadata;

    #[Required('payment_id')]
    public string $paymentID;

    /**
     * Which processor handled this payment. `stripe` / `adyen` for BYOP routes
     * (the merchant's own payment connector); `dodo` for everything Dodo
     * processed itself.
     *
     * @var value-of<PaymentProvider> $paymentProvider
     */
    #[Required('payment_provider', enum: PaymentProvider::class)]
    public string $paymentProvider;

    /**
     * The retry attempt number of this payment. The value is `0` for the original
     * payment. Each retry after a failed subscription renewal adds `1`. The value
     * is always `0` for a payment that is not for a subscription.
     */
    #[Required('retry_attempt')]
    public int $retryAttempt;

    /**
     * The service period of each subscription that this payment pays for.
     * The order is the same as `subscription_ids`. For a plan change charge, the
     * period starts at the plan change and ends at the next billing date. The list
     * is empty unless the payment status is `succeeded`. The list is also empty for
     * a one-time payment, an on-demand charge, or a payment method update.
     * The list is set for `new`, `renewal` and `plan_change` charges that succeeded.
     * It can be empty for some zero-amount payments.
     * A `renewal` with no entry for its subscription bills usage only.
     * That payment does not extend the service period.
     *
     * @var list<SubscriptionServicePeriod> $servicePeriods
     */
    #[Required('service_periods', list: SubscriptionServicePeriod::class)]
    public array $servicePeriods;

    /**
     * Every subscription that this payment starts or charges, in a stable order.
     * It is empty for a one-time payment. It holds the value of `subscription_id`
     * when the payment names one subscription.
     *
     * @var list<string> $subscriptionIDs
     */
    #[Required('subscription_ids', list: 'string')]
    public array $subscriptionIDs;

    #[Required('total_amount')]
    public int $totalAmount;

    /**
     * Expiry month of the card, as two digits from `01` to `12`. For Apple Pay and
     * Google Pay, this is the expiry of the wallet token, which can differ from the
     * expiry of the physical card.
     */
    #[Optional('card_exp_month', nullable: true)]
    public ?string $cardExpMonth;

    /**
     * Expiry year of the card, as four digits, for example `2029`. For Apple Pay and
     * Google Pay, this is the expiry of the wallet token, which can differ from the
     * expiry of the physical card.
     */
    #[Optional('card_exp_year', nullable: true)]
    public ?string $cardExpYear;

    /**
     * The last four digits of the card.
     */
    #[Optional('card_last_four', nullable: true)]
    public ?string $cardLastFour;

    /**
     * Card network, in lowercase, for example `visa`, `mastercard` or `amex`. Older payments can
     * carry other casing.
     */
    #[Optional('card_network', nullable: true)]
    public ?string $cardNetwork;

    /**
     * The type of card, in lowercase: `credit`, `debit` or `prepaid`. Older payments can carry
     * other casing.
     */
    #[Optional('card_type', nullable: true)]
    public ?string $cardType;

    /**
     * The type of subscription charge that this payment is for. Refer to `ChargeType`.
     * The value is set for each payment status, not only for `succeeded`.
     * The value is null when this payment charges no subscription.
     *
     * @var value-of<ChargeType>|null $chargeType
     */
    #[Optional('charge_type', enum: ChargeType::class, nullable: true)]
    public ?string $chargeType;

    /**
     * The ID of the checkout session for this payment. The value is null when
     * the payment does not use a checkout session.
     */
    #[Optional('checkout_session_id', nullable: true)]
    public ?string $checkoutSessionID;

    /**
     * The most recent dispute status for this payment. None if no disputes exist.
     *
     * @var value-of<DisputeStatus>|null $disputeStatus
     */
    #[Optional('dispute_status', enum: DisputeStatus::class, nullable: true)]
    public ?string $disputeStatus;

    /**
     * Invoice ID for this payment. Uses India-specific invoice ID if available.
     */
    #[Optional('invoice_id', nullable: true)]
    public ?string $invoiceID;

    /**
     * @deprecated Use `GET /invoices/payments/{payment_id}` with an API key.
     *
     * DEPRECATED: Use `GET /invoices/payments/{payment_id}` with an API key.
     * URL to download the invoice PDF for this payment. The URL has no signed token. If the
     * business asks for a credential on its invoice links, the URL needs an API key.
     */
    #[Optional('invoice_url', nullable: true)]
    public ?string $invoiceURL;

    #[Optional('payment_method', nullable: true)]
    public ?string $paymentMethod;

    #[Optional('payment_method_type', nullable: true)]
    public ?string $paymentMethodType;

    /**
     * Summary of the refund status for this payment. None if no succeeded refunds exist.
     *
     * @var value-of<PaymentRefundStatus>|null $refundStatus
     */
    #[Optional('refund_status', enum: PaymentRefundStatus::class, nullable: true)]
    public ?string $refundStatus;

    /** @var value-of<IntentStatus>|null $status */
    #[Optional(enum: IntentStatus::class, nullable: true)]
    public ?string $status;

    #[Optional('subscription_id', nullable: true)]
    public ?string $subscriptionID;

    /**
     * How the cardholder completed the 3DS authentication. The value is null when the processor
     * does not report it.
     *
     * @var value-of<ThreeDSFlow>|null $threeDSFlow
     */
    #[Optional('three_ds_flow', enum: ThreeDSFlow::class, nullable: true)]
    public ?string $threeDSFlow;

    /**
     * The result of the 3DS authentication, as the processor reports it. The value is null when
     * the processor reports no 3DS data, for example when the payment did not use 3DS.
     *
     * @var value-of<ThreeDSStatus>|null $threeDSStatus
     */
    #[Optional('three_ds_status', enum: ThreeDSStatus::class, nullable: true)]
    public ?string $threeDSStatus;

    /**
     * The 3DS protocol version, for example `2.2.0`. The value is null when the processor does
     * not report it.
     */
    #[Optional('three_ds_version', nullable: true)]
    public ?string $threeDSVersion;

    /**
     * The upsell journey, when the payment is for an upsell offer. The value is null for each other
     * payment, also for the first payment of the journey. Refer to `GET /upsell-journeys/{id}`.
     */
    #[Optional('upsell_journey_id', nullable: true)]
    public ?string $upsellJourneyID;

    /**
     * `new PaymentListResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * PaymentListResponse::with(
     *   billingCountry: ...,
     *   brandID: ...,
     *   createdAt: ...,
     *   currency: ...,
     *   customer: ...,
     *   digitalProductsDelivered: ...,
     *   hasLicenseKey: ...,
     *   includesUsage: ...,
     *   isMultiSubscription: ...,
     *   metadata: ...,
     *   paymentID: ...,
     *   paymentProvider: ...,
     *   retryAttempt: ...,
     *   servicePeriods: ...,
     *   subscriptionIDs: ...,
     *   totalAmount: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new PaymentListResponse)
     *   ->withBillingCountry(...)
     *   ->withBrandID(...)
     *   ->withCreatedAt(...)
     *   ->withCurrency(...)
     *   ->withCustomer(...)
     *   ->withDigitalProductsDelivered(...)
     *   ->withHasLicenseKey(...)
     *   ->withIncludesUsage(...)
     *   ->withIsMultiSubscription(...)
     *   ->withMetadata(...)
     *   ->withPaymentID(...)
     *   ->withPaymentProvider(...)
     *   ->withRetryAttempt(...)
     *   ->withServicePeriods(...)
     *   ->withSubscriptionIDs(...)
     *   ->withTotalAmount(...)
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
     * @param CustomerLimitedDetails|CustomerLimitedDetailsShape $customer
     * @param array<string,MetadataItemShape> $metadata
     * @param PaymentProvider|value-of<PaymentProvider> $paymentProvider
     * @param list<SubscriptionServicePeriod|SubscriptionServicePeriodShape> $servicePeriods
     * @param list<string> $subscriptionIDs
     * @param ChargeType|value-of<ChargeType>|null $chargeType
     * @param DisputeStatus|value-of<DisputeStatus>|null $disputeStatus
     * @param PaymentRefundStatus|value-of<PaymentRefundStatus>|null $refundStatus
     * @param IntentStatus|value-of<IntentStatus>|null $status
     * @param ThreeDSFlow|value-of<ThreeDSFlow>|null $threeDSFlow
     * @param ThreeDSStatus|value-of<ThreeDSStatus>|null $threeDSStatus
     */
    public static function with(
        CountryCode|string $billingCountry,
        string $brandID,
        \DateTimeInterface $createdAt,
        Currency|string $currency,
        CustomerLimitedDetails|array $customer,
        bool $digitalProductsDelivered,
        bool $hasLicenseKey,
        bool $includesUsage,
        bool $isMultiSubscription,
        array $metadata,
        string $paymentID,
        PaymentProvider|string $paymentProvider,
        int $retryAttempt,
        array $servicePeriods,
        array $subscriptionIDs,
        int $totalAmount,
        ?string $cardExpMonth = null,
        ?string $cardExpYear = null,
        ?string $cardLastFour = null,
        ?string $cardNetwork = null,
        ?string $cardType = null,
        ChargeType|string|null $chargeType = null,
        ?string $checkoutSessionID = null,
        DisputeStatus|string|null $disputeStatus = null,
        ?string $invoiceID = null,
        ?string $invoiceURL = null,
        ?string $paymentMethod = null,
        ?string $paymentMethodType = null,
        PaymentRefundStatus|string|null $refundStatus = null,
        IntentStatus|string|null $status = null,
        ?string $subscriptionID = null,
        ThreeDSFlow|string|null $threeDSFlow = null,
        ThreeDSStatus|string|null $threeDSStatus = null,
        ?string $threeDSVersion = null,
        ?string $upsellJourneyID = null,
    ): self {
        $self = new self;

        $self['billingCountry'] = $billingCountry;
        $self['brandID'] = $brandID;
        $self['createdAt'] = $createdAt;
        $self['currency'] = $currency;
        $self['customer'] = $customer;
        $self['digitalProductsDelivered'] = $digitalProductsDelivered;
        $self['hasLicenseKey'] = $hasLicenseKey;
        $self['includesUsage'] = $includesUsage;
        $self['isMultiSubscription'] = $isMultiSubscription;
        $self['metadata'] = $metadata;
        $self['paymentID'] = $paymentID;
        $self['paymentProvider'] = $paymentProvider;
        $self['retryAttempt'] = $retryAttempt;
        $self['servicePeriods'] = $servicePeriods;
        $self['subscriptionIDs'] = $subscriptionIDs;
        $self['totalAmount'] = $totalAmount;

        null !== $cardExpMonth && $self['cardExpMonth'] = $cardExpMonth;
        null !== $cardExpYear && $self['cardExpYear'] = $cardExpYear;
        null !== $cardLastFour && $self['cardLastFour'] = $cardLastFour;
        null !== $cardNetwork && $self['cardNetwork'] = $cardNetwork;
        null !== $cardType && $self['cardType'] = $cardType;
        null !== $chargeType && $self['chargeType'] = $chargeType;
        null !== $checkoutSessionID && $self['checkoutSessionID'] = $checkoutSessionID;
        null !== $disputeStatus && $self['disputeStatus'] = $disputeStatus;
        null !== $invoiceID && $self['invoiceID'] = $invoiceID;
        null !== $invoiceURL && $self['invoiceURL'] = $invoiceURL;
        null !== $paymentMethod && $self['paymentMethod'] = $paymentMethod;
        null !== $paymentMethodType && $self['paymentMethodType'] = $paymentMethodType;
        null !== $refundStatus && $self['refundStatus'] = $refundStatus;
        null !== $status && $self['status'] = $status;
        null !== $subscriptionID && $self['subscriptionID'] = $subscriptionID;
        null !== $threeDSFlow && $self['threeDSFlow'] = $threeDSFlow;
        null !== $threeDSStatus && $self['threeDSStatus'] = $threeDSStatus;
        null !== $threeDSVersion && $self['threeDSVersion'] = $threeDSVersion;
        null !== $upsellJourneyID && $self['upsellJourneyID'] = $upsellJourneyID;

        return $self;
    }

    /**
     * The country of the billing address of the payment.
     *
     * @param CountryCode|value-of<CountryCode> $billingCountry
     */
    public function withBillingCountry(CountryCode|string $billingCountry): self
    {
        $self = clone $this;
        $self['billingCountry'] = $billingCountry;

        return $self;
    }

    public function withBrandID(string $brandID): self
    {
        $self = clone $this;
        $self['brandID'] = $brandID;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * @param Currency|value-of<Currency> $currency
     */
    public function withCurrency(Currency|string $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }

    /**
     * @param CustomerLimitedDetails|CustomerLimitedDetailsShape $customer
     */
    public function withCustomer(CustomerLimitedDetails|array $customer): self
    {
        $self = clone $this;
        $self['customer'] = $customer;

        return $self;
    }

    public function withDigitalProductsDelivered(
        bool $digitalProductsDelivered
    ): self {
        $self = clone $this;
        $self['digitalProductsDelivered'] = $digitalProductsDelivered;

        return $self;
    }

    public function withHasLicenseKey(bool $hasLicenseKey): self
    {
        $self = clone $this;
        $self['hasLicenseKey'] = $hasLicenseKey;

        return $self;
    }

    /**
     * True when this payment also bills metered usage or credit overage. The usage is
     * for the billing cycle before the service period, not for the service period.
     * The value is set for each payment status. It is false when `charge_type` is null.
     */
    public function withIncludesUsage(bool $includesUsage): self
    {
        $self = clone $this;
        $self['includesUsage'] = $includesUsage;

        return $self;
    }

    /**
     * True when one payment starts more than one subscription. Read this field
     * to find the payment type. Do not read the length of `subscription_ids`.
     * Do not read `subscription_id` for null.
     */
    public function withIsMultiSubscription(bool $isMultiSubscription): self
    {
        $self = clone $this;
        $self['isMultiSubscription'] = $isMultiSubscription;

        return $self;
    }

    /**
     * Arbitrary key-value metadata. Values can be string, integer, number, or boolean.
     *
     * @param array<string,MetadataItemShape> $metadata
     */
    public function withMetadata(array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    public function withPaymentID(string $paymentID): self
    {
        $self = clone $this;
        $self['paymentID'] = $paymentID;

        return $self;
    }

    /**
     * Which processor handled this payment. `stripe` / `adyen` for BYOP routes
     * (the merchant's own payment connector); `dodo` for everything Dodo
     * processed itself.
     *
     * @param PaymentProvider|value-of<PaymentProvider> $paymentProvider
     */
    public function withPaymentProvider(
        PaymentProvider|string $paymentProvider
    ): self {
        $self = clone $this;
        $self['paymentProvider'] = $paymentProvider;

        return $self;
    }

    /**
     * The retry attempt number of this payment. The value is `0` for the original
     * payment. Each retry after a failed subscription renewal adds `1`. The value
     * is always `0` for a payment that is not for a subscription.
     */
    public function withRetryAttempt(int $retryAttempt): self
    {
        $self = clone $this;
        $self['retryAttempt'] = $retryAttempt;

        return $self;
    }

    /**
     * The service period of each subscription that this payment pays for.
     * The order is the same as `subscription_ids`. For a plan change charge, the
     * period starts at the plan change and ends at the next billing date. The list
     * is empty unless the payment status is `succeeded`. The list is also empty for
     * a one-time payment, an on-demand charge, or a payment method update.
     * The list is set for `new`, `renewal` and `plan_change` charges that succeeded.
     * It can be empty for some zero-amount payments.
     * A `renewal` with no entry for its subscription bills usage only.
     * That payment does not extend the service period.
     *
     * @param list<SubscriptionServicePeriod|SubscriptionServicePeriodShape> $servicePeriods
     */
    public function withServicePeriods(array $servicePeriods): self
    {
        $self = clone $this;
        $self['servicePeriods'] = $servicePeriods;

        return $self;
    }

    /**
     * Every subscription that this payment starts or charges, in a stable order.
     * It is empty for a one-time payment. It holds the value of `subscription_id`
     * when the payment names one subscription.
     *
     * @param list<string> $subscriptionIDs
     */
    public function withSubscriptionIDs(array $subscriptionIDs): self
    {
        $self = clone $this;
        $self['subscriptionIDs'] = $subscriptionIDs;

        return $self;
    }

    public function withTotalAmount(int $totalAmount): self
    {
        $self = clone $this;
        $self['totalAmount'] = $totalAmount;

        return $self;
    }

    /**
     * Expiry month of the card, as two digits from `01` to `12`. For Apple Pay and
     * Google Pay, this is the expiry of the wallet token, which can differ from the
     * expiry of the physical card.
     */
    public function withCardExpMonth(?string $cardExpMonth): self
    {
        $self = clone $this;
        $self['cardExpMonth'] = $cardExpMonth;

        return $self;
    }

    /**
     * Expiry year of the card, as four digits, for example `2029`. For Apple Pay and
     * Google Pay, this is the expiry of the wallet token, which can differ from the
     * expiry of the physical card.
     */
    public function withCardExpYear(?string $cardExpYear): self
    {
        $self = clone $this;
        $self['cardExpYear'] = $cardExpYear;

        return $self;
    }

    /**
     * The last four digits of the card.
     */
    public function withCardLastFour(?string $cardLastFour): self
    {
        $self = clone $this;
        $self['cardLastFour'] = $cardLastFour;

        return $self;
    }

    /**
     * Card network, in lowercase, for example `visa`, `mastercard` or `amex`. Older payments can
     * carry other casing.
     */
    public function withCardNetwork(?string $cardNetwork): self
    {
        $self = clone $this;
        $self['cardNetwork'] = $cardNetwork;

        return $self;
    }

    /**
     * The type of card, in lowercase: `credit`, `debit` or `prepaid`. Older payments can carry
     * other casing.
     */
    public function withCardType(?string $cardType): self
    {
        $self = clone $this;
        $self['cardType'] = $cardType;

        return $self;
    }

    /**
     * The type of subscription charge that this payment is for. Refer to `ChargeType`.
     * The value is set for each payment status, not only for `succeeded`.
     * The value is null when this payment charges no subscription.
     *
     * @param ChargeType|value-of<ChargeType>|null $chargeType
     */
    public function withChargeType(ChargeType|string|null $chargeType): self
    {
        $self = clone $this;
        $self['chargeType'] = $chargeType;

        return $self;
    }

    /**
     * The ID of the checkout session for this payment. The value is null when
     * the payment does not use a checkout session.
     */
    public function withCheckoutSessionID(?string $checkoutSessionID): self
    {
        $self = clone $this;
        $self['checkoutSessionID'] = $checkoutSessionID;

        return $self;
    }

    /**
     * The most recent dispute status for this payment. None if no disputes exist.
     *
     * @param DisputeStatus|value-of<DisputeStatus>|null $disputeStatus
     */
    public function withDisputeStatus(
        DisputeStatus|string|null $disputeStatus
    ): self {
        $self = clone $this;
        $self['disputeStatus'] = $disputeStatus;

        return $self;
    }

    /**
     * Invoice ID for this payment. Uses India-specific invoice ID if available.
     */
    public function withInvoiceID(?string $invoiceID): self
    {
        $self = clone $this;
        $self['invoiceID'] = $invoiceID;

        return $self;
    }

    /**
     * DEPRECATED: Use `GET /invoices/payments/{payment_id}` with an API key.
     * URL to download the invoice PDF for this payment. The URL has no signed token. If the
     * business asks for a credential on its invoice links, the URL needs an API key.
     */
    public function withInvoiceURL(?string $invoiceURL): self
    {
        $self = clone $this;
        $self['invoiceURL'] = $invoiceURL;

        return $self;
    }

    public function withPaymentMethod(?string $paymentMethod): self
    {
        $self = clone $this;
        $self['paymentMethod'] = $paymentMethod;

        return $self;
    }

    public function withPaymentMethodType(?string $paymentMethodType): self
    {
        $self = clone $this;
        $self['paymentMethodType'] = $paymentMethodType;

        return $self;
    }

    /**
     * Summary of the refund status for this payment. None if no succeeded refunds exist.
     *
     * @param PaymentRefundStatus|value-of<PaymentRefundStatus>|null $refundStatus
     */
    public function withRefundStatus(
        PaymentRefundStatus|string|null $refundStatus
    ): self {
        $self = clone $this;
        $self['refundStatus'] = $refundStatus;

        return $self;
    }

    /**
     * @param IntentStatus|value-of<IntentStatus>|null $status
     */
    public function withStatus(IntentStatus|string|null $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    public function withSubscriptionID(?string $subscriptionID): self
    {
        $self = clone $this;
        $self['subscriptionID'] = $subscriptionID;

        return $self;
    }

    /**
     * How the cardholder completed the 3DS authentication. The value is null when the processor
     * does not report it.
     *
     * @param ThreeDSFlow|value-of<ThreeDSFlow>|null $threeDSFlow
     */
    public function withThreeDSFlow(ThreeDSFlow|string|null $threeDSFlow): self
    {
        $self = clone $this;
        $self['threeDSFlow'] = $threeDSFlow;

        return $self;
    }

    /**
     * The result of the 3DS authentication, as the processor reports it. The value is null when
     * the processor reports no 3DS data, for example when the payment did not use 3DS.
     *
     * @param ThreeDSStatus|value-of<ThreeDSStatus>|null $threeDSStatus
     */
    public function withThreeDSStatus(
        ThreeDSStatus|string|null $threeDSStatus
    ): self {
        $self = clone $this;
        $self['threeDSStatus'] = $threeDSStatus;

        return $self;
    }

    /**
     * The 3DS protocol version, for example `2.2.0`. The value is null when the processor does
     * not report it.
     */
    public function withThreeDSVersion(?string $threeDSVersion): self
    {
        $self = clone $this;
        $self['threeDSVersion'] = $threeDSVersion;

        return $self;
    }

    /**
     * The upsell journey, when the payment is for an upsell offer. The value is null for each other
     * payment, also for the first payment of the journey. Refer to `GET /upsell-journeys/{id}`.
     */
    public function withUpsellJourneyID(?string $upsellJourneyID): self
    {
        $self = clone $this;
        $self['upsellJourneyID'] = $upsellJourneyID;

        return $self;
    }
}
