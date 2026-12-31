<?php

declare(strict_types=1);

namespace Dodopayments\WebhookEvents\WebhookPayload\Data;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Discounts\DiscountDetail;
use Dodopayments\Disputes\Dispute;
use Dodopayments\Misc\CountryCode;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\MetadataItem;
use Dodopayments\Payments\AcceptedPolicy;
use Dodopayments\Payments\BillingAddress;
use Dodopayments\Payments\ChargeType;
use Dodopayments\Payments\CustomerLimitedDetails;
use Dodopayments\Payments\CustomFieldResponse;
use Dodopayments\Payments\IntentStatus;
use Dodopayments\Payments\Payment\PaymentProvider;
use Dodopayments\Payments\Payment\ProductCart;
use Dodopayments\Payments\PaymentRefundStatus;
use Dodopayments\Payments\RefundListItem;
use Dodopayments\Payments\SubscriptionServicePeriod;
use Dodopayments\Payments\ThreeDSFlow;
use Dodopayments\Payments\ThreeDSStatus;

/**
 * @phpstan-import-type MetadataItemVariants from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type AcceptedPolicyShape from \Dodopayments\Payments\AcceptedPolicy
 * @phpstan-import-type BillingAddressShape from \Dodopayments\Payments\BillingAddress
 * @phpstan-import-type CustomerLimitedDetailsShape from \Dodopayments\Payments\CustomerLimitedDetails
 * @phpstan-import-type DisputeShape from \Dodopayments\Disputes\Dispute
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type RefundListItemShape from \Dodopayments\Payments\RefundListItem
 * @phpstan-import-type SubscriptionServicePeriodShape from \Dodopayments\Payments\SubscriptionServicePeriod
 * @phpstan-import-type CustomFieldResponseShape from \Dodopayments\Payments\CustomFieldResponse
 * @phpstan-import-type DiscountDetailShape from \Dodopayments\Discounts\DiscountDetail
 * @phpstan-import-type ProductCartShape from \Dodopayments\Payments\Payment\ProductCart
 *
 * @phpstan-type PaymentShape = array{
 *   acceptedPolicies: list<AcceptedPolicy|AcceptedPolicyShape>,
 *   billing: BillingAddress|BillingAddressShape,
 *   brandID: string,
 *   businessID: string,
 *   createdAt: \DateTimeInterface,
 *   currency: Currency|value-of<Currency>,
 *   customer: CustomerLimitedDetails|CustomerLimitedDetailsShape,
 *   digitalProductsDelivered: bool,
 *   disputes: list<\Dodopayments\Disputes\Dispute|DisputeShape>,
 *   includesUsage: bool,
 *   isMultiSubscription: bool,
 *   isUpdatePaymentMethod: bool,
 *   metadata: array<string,MetadataItemShape>,
 *   paymentID: string,
 *   paymentProvider: PaymentProvider|value-of<PaymentProvider>,
 *   refunds: list<RefundListItem|RefundListItemShape>,
 *   retryAttempt: int,
 *   servicePeriods: list<SubscriptionServicePeriod|SubscriptionServicePeriodShape>,
 *   settlementAmount: int,
 *   settlementCurrency: Currency|value-of<Currency>,
 *   subscriptionIDs: list<string>,
 *   termsAccepted: bool,
 *   totalAmount: int,
 *   cardExpMonth?: string|null,
 *   cardExpYear?: string|null,
 *   cardHolderName?: string|null,
 *   cardIssuingCountry?: null|CountryCode|value-of<CountryCode>,
 *   cardLastFour?: string|null,
 *   cardNetwork?: string|null,
 *   cardType?: string|null,
 *   chargeType?: null|ChargeType|value-of<ChargeType>,
 *   checkoutSessionID?: string|null,
 *   customFieldResponses?: list<CustomFieldResponse|CustomFieldResponseShape>|null,
 *   discountID?: string|null,
 *   discounts?: list<DiscountDetail|DiscountDetailShape>|null,
 *   errorCode?: string|null,
 *   errorMessage?: string|null,
 *   invoiceID?: string|null,
 *   invoiceURL?: string|null,
 *   paymentLink?: string|null,
 *   paymentMethod?: string|null,
 *   paymentMethodID?: string|null,
 *   paymentMethodType?: string|null,
 *   productCart?: list<ProductCart|ProductCartShape>|null,
 *   refundStatus?: null|PaymentRefundStatus|value-of<PaymentRefundStatus>,
 *   settlementFee?: int|null,
 *   settlementTax?: int|null,
 *   status?: null|IntentStatus|value-of<IntentStatus>,
 *   subscriptionID?: string|null,
 *   tax?: int|null,
 *   termsAcceptedAt?: \DateTimeInterface|null,
 *   threeDSFlow?: null|ThreeDSFlow|value-of<ThreeDSFlow>,
 *   threeDSStatus?: null|ThreeDSStatus|value-of<ThreeDSStatus>,
 *   threeDSVersion?: string|null,
 *   updatedAt?: \DateTimeInterface|null,
 *   upsellJourneyID?: string|null,
 *   payloadType: 'Payment',
 * }
 */
final class Payment implements BaseModel
{
    /** @use SdkModel<PaymentShape> */
    use SdkModel;

    /** @var 'Payment' $payloadType */
    #[Required('payload_type')]
    public string $payloadType = 'Payment';

    /**
     * The policy links that the customer accepted, one item for each brand. Empty when
     * `terms_accepted` is false.
     *
     * @var list<AcceptedPolicy> $acceptedPolicies
     */
    #[Required('accepted_policies', list: AcceptedPolicy::class)]
    public array $acceptedPolicies;

    #[Required]
    public BillingAddress $billing;

    /**
     * brand id this payment belongs to.
     */
    #[Required('brand_id')]
    public string $brandID;

    /**
     * Identifier of the business associated with the payment.
     */
    #[Required('business_id')]
    public string $businessID;

    /**
     * Timestamp when the payment was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /** @var value-of<Currency> $currency */
    #[Required(enum: Currency::class)]
    public string $currency;

    #[Required]
    public CustomerLimitedDetails $customer;

    /**
     * Whether the digital products purchased in this payment have been delivered.
     */
    #[Required('digital_products_delivered')]
    public bool $digitalProductsDelivered;

    /**
     * List of disputes associated with this payment.
     *
     * @var list<Dispute> $disputes
     */
    #[Required(list: Dispute::class)]
    public array $disputes;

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
     * Whether this payment was created solely to update a subscription's
     * payment method (a zero-/setup-amount charge). `false` for normal charges.
     */
    #[Required('is_update_payment_method')]
    public bool $isUpdatePaymentMethod;

    /**
     * Arbitrary key-value metadata. Values can be string, integer, number, or boolean.
     *
     * @var array<string,MetadataItemVariants> $metadata
     */
    #[Required(map: MetadataItem::class)]
    public array $metadata;

    /**
     * Unique identifier for the payment.
     */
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
     * List of refunds issued for this payment.
     *
     * @var list<RefundListItem> $refunds
     */
    #[Required(list: RefundListItem::class)]
    public array $refunds;

    /**
     * Retry attempt number for subscription renewal payments.
     * `0` for the original payment, `1`+ for each scheduled off-session
     * retry after a failed renewal. Always `0` for non-subscription payments.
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
     * The amount that will be credited to your Dodo balance after currency conversion and processing.
     * Especially relevant for adaptive pricing where the customer's payment currency differs from your settlement currency.
     */
    #[Required('settlement_amount')]
    public int $settlementAmount;

    /** @var value-of<Currency> $settlementCurrency */
    #[Required('settlement_currency', enum: Currency::class)]
    public string $settlementCurrency;

    /**
     * Every subscription that this payment starts or charges, in a stable order.
     * It is empty for a one-time payment. It holds the value of `subscription_id`
     * when the payment names one subscription.
     *
     * @var list<string> $subscriptionIDs
     */
    #[Required('subscription_ids', list: 'string')]
    public array $subscriptionIDs;

    /**
     * True when the customer accepted the policy links of the merchant at checkout. A later
     * payment of the same subscription (a renewal, a retry or a plan change) shows the
     * acceptance of the first payment of the subscription.
     */
    #[Required('terms_accepted')]
    public bool $termsAccepted;

    /**
     * Total amount charged to the customer including tax, in the currency's smallest unit
     * (e.g. cents for USD, yen for JPY, fils for KWD — see the currency's decimal places).
     */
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
     * Cardholder name.
     */
    #[Optional('card_holder_name', nullable: true)]
    public ?string $cardHolderName;

    /**
     * ISO country code alpha2 variant.
     *
     * @var value-of<CountryCode>|null $cardIssuingCountry
     */
    #[Optional('card_issuing_country', enum: CountryCode::class)]
    public ?string $cardIssuingCountry;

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
     * The type of subscription charge that a payment is for.
     *
     * A payment has one invoice, and the invoice has one type. Thus each payment has
     * one charge type. A payment that charges no subscription has no charge type.
     *
     * - `new`: the first payment of one or more subscriptions. A retry of that payment
     *   is also `new`. A cart with new subscriptions and one-time products is `new`.
     *   Read the one-time products from `product_cart`.
     * - `renewal`: a charge at the billing date. A dunning retry and a manual retry of
     *   that charge are also `renewal`. A `renewal` does not always extend the service
     *   period. For example, the usage settlement of a paused subscription is a `renewal`
     *   with `includes_usage` true and no entry in `service_periods`. Examine
     *   `service_periods` before you extend access.
     * - `plan_change`: a charge for a plan change. The change applies now or at the next billing date.
     * - `on_demand`: an on-demand charge of an on-demand subscription.
     *
     * @var value-of<ChargeType>|null $chargeType
     */
    #[Optional('charge_type', enum: ChargeType::class)]
    public ?string $chargeType;

    /**
     * If payment is made using a checkout session,
     * this field is set to the id of the session.
     */
    #[Optional('checkout_session_id', nullable: true)]
    public ?string $checkoutSessionID;

    /**
     * Customer's responses to custom fields collected during checkout.
     *
     * @var list<CustomFieldResponse>|null $customFieldResponses
     */
    #[Optional(
        'custom_field_responses',
        list: CustomFieldResponse::class,
        nullable: true
    )]
    public ?array $customFieldResponses;

    /**
     * @deprecated Use `discounts` instead.
     *
     * DEPRECATED: Use discounts instead. Returns the first discount's ID if present.
     */
    #[Optional('discount_id', nullable: true)]
    public ?string $discountID;

    /**
     * All stacked discounts applied, ordered by position.
     *
     * @var list<DiscountDetail>|null $discounts
     */
    #[Optional(list: DiscountDetail::class, nullable: true)]
    public ?array $discounts;

    /**
     * An error code if the payment failed.
     */
    #[Optional('error_code', nullable: true)]
    public ?string $errorCode;

    /**
     * An error message if the payment failed. When `error_code` is a recognised
     * unified code, this is the merchant-facing headline + recommended action
     * (Payment Details copy) rather than the raw connector text.
     */
    #[Optional('error_message', nullable: true)]
    public ?string $errorMessage;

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

    /**
     * Checkout URL.
     */
    #[Optional('payment_link', nullable: true)]
    public ?string $paymentLink;

    /**
     * Payment method used by customer (e.g. "card", "bank_transfer").
     */
    #[Optional('payment_method', nullable: true)]
    public ?string $paymentMethod;

    /**
     * Identifier of the saved payment method used for this payment, if any.
     */
    #[Optional('payment_method_id', nullable: true)]
    public ?string $paymentMethodID;

    /**
     * Specific type of payment method (e.g. "visa", "mastercard").
     */
    #[Optional('payment_method_type', nullable: true)]
    public ?string $paymentMethodType;

    /**
     * List of products purchased in a one-time payment.
     *
     * @var list<ProductCart>|null $productCart
     */
    #[Optional('product_cart', list: ProductCart::class, nullable: true)]
    public ?array $productCart;

    /** @var value-of<PaymentRefundStatus>|null $refundStatus */
    #[Optional('refund_status', enum: PaymentRefundStatus::class)]
    public ?string $refundStatus;

    /**
     * Dodo's fees for this payment, less any fee credit, in `settlement_currency`. It is null
     * until the fees are posted. Normally they are posted when the payment succeeds. For IC++
     * pricing, it is null until the processor settles the payment. It is also null when a fee
     * row is in another currency, for example the USD BYOP fee of a payment that settles in
     * another currency.
     */
    #[Optional('settlement_fee', nullable: true)]
    public ?int $settlementFee;

    /**
     * This represents the portion of settlement_amount that corresponds to taxes collected.
     * Especially relevant for adaptive pricing where the tax component must be tracked separately
     * in your Dodo balance.
     */
    #[Optional('settlement_tax', nullable: true)]
    public ?int $settlementTax;

    /** @var value-of<IntentStatus>|null $status */
    #[Optional(enum: IntentStatus::class)]
    public ?string $status;

    /**
     * Identifier of the subscription if payment is part of a subscription.
     * A multi-subscription payment leaves this null, because no single
     * subscription owns the payment. Read `subscription_ids` for those.
     */
    #[Optional('subscription_id', nullable: true)]
    public ?string $subscriptionID;

    /**
     * Amount of tax collected in the currency's smallest unit
     * (e.g. cents for USD, yen for JPY, fils for KWD).
     */
    #[Optional(nullable: true)]
    public ?int $tax;

    /**
     * The time when the customer accepted the policy links. Null when `terms_accepted` is false.
     */
    #[Optional('terms_accepted_at', nullable: true)]
    public ?\DateTimeInterface $termsAcceptedAt;

    /**
     * How the cardholder completed the 3DS authentication.
     *
     * @var value-of<ThreeDSFlow>|null $threeDSFlow
     */
    #[Optional('three_ds_flow', enum: ThreeDSFlow::class)]
    public ?string $threeDSFlow;

    /**
     * The result of the 3DS authentication of a card payment, as the processor reports it.
     *
     * @var value-of<ThreeDSStatus>|null $threeDSStatus
     */
    #[Optional('three_ds_status', enum: ThreeDSStatus::class)]
    public ?string $threeDSStatus;

    /**
     * The 3DS protocol version, for example `2.2.0`. The value is null when the processor does
     * not report it.
     */
    #[Optional('three_ds_version', nullable: true)]
    public ?string $threeDSVersion;

    /**
     * Timestamp when the payment was last updated.
     */
    #[Optional('updated_at', nullable: true)]
    public ?\DateTimeInterface $updatedAt;

    /**
     * The upsell journey, when the payment is for an upsell offer. The value is null for each other
     * payment, also for the first payment of the journey. Refer to `GET /upsell-journeys/{id}`.
     */
    #[Optional('upsell_journey_id', nullable: true)]
    public ?string $upsellJourneyID;

    /**
     * `new Payment()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Payment::with(
     *   acceptedPolicies: ...,
     *   billing: ...,
     *   brandID: ...,
     *   businessID: ...,
     *   createdAt: ...,
     *   currency: ...,
     *   customer: ...,
     *   digitalProductsDelivered: ...,
     *   disputes: ...,
     *   includesUsage: ...,
     *   isMultiSubscription: ...,
     *   isUpdatePaymentMethod: ...,
     *   metadata: ...,
     *   paymentID: ...,
     *   paymentProvider: ...,
     *   refunds: ...,
     *   retryAttempt: ...,
     *   servicePeriods: ...,
     *   settlementAmount: ...,
     *   settlementCurrency: ...,
     *   subscriptionIDs: ...,
     *   termsAccepted: ...,
     *   totalAmount: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Payment)
     *   ->withAcceptedPolicies(...)
     *   ->withBilling(...)
     *   ->withBrandID(...)
     *   ->withBusinessID(...)
     *   ->withCreatedAt(...)
     *   ->withCurrency(...)
     *   ->withCustomer(...)
     *   ->withDigitalProductsDelivered(...)
     *   ->withDisputes(...)
     *   ->withIncludesUsage(...)
     *   ->withIsMultiSubscription(...)
     *   ->withIsUpdatePaymentMethod(...)
     *   ->withMetadata(...)
     *   ->withPaymentID(...)
     *   ->withPaymentProvider(...)
     *   ->withRefunds(...)
     *   ->withRetryAttempt(...)
     *   ->withServicePeriods(...)
     *   ->withSettlementAmount(...)
     *   ->withSettlementCurrency(...)
     *   ->withSubscriptionIDs(...)
     *   ->withTermsAccepted(...)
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
     * @param list<AcceptedPolicy|AcceptedPolicyShape> $acceptedPolicies
     * @param BillingAddress|BillingAddressShape $billing
     * @param Currency|value-of<Currency> $currency
     * @param CustomerLimitedDetails|CustomerLimitedDetailsShape $customer
     * @param list<Dispute|DisputeShape> $disputes
     * @param array<string,MetadataItemShape> $metadata
     * @param PaymentProvider|value-of<PaymentProvider> $paymentProvider
     * @param list<RefundListItem|RefundListItemShape> $refunds
     * @param list<SubscriptionServicePeriod|SubscriptionServicePeriodShape> $servicePeriods
     * @param Currency|value-of<Currency> $settlementCurrency
     * @param list<string> $subscriptionIDs
     * @param CountryCode|value-of<CountryCode>|null $cardIssuingCountry
     * @param ChargeType|value-of<ChargeType>|null $chargeType
     * @param list<CustomFieldResponse|CustomFieldResponseShape>|null $customFieldResponses
     * @param list<DiscountDetail|DiscountDetailShape>|null $discounts
     * @param list<ProductCart|ProductCartShape>|null $productCart
     * @param PaymentRefundStatus|value-of<PaymentRefundStatus>|null $refundStatus
     * @param IntentStatus|value-of<IntentStatus>|null $status
     * @param ThreeDSFlow|value-of<ThreeDSFlow>|null $threeDSFlow
     * @param ThreeDSStatus|value-of<ThreeDSStatus>|null $threeDSStatus
     */
    public static function with(
        array $acceptedPolicies,
        BillingAddress|array $billing,
        string $brandID,
        string $businessID,
        \DateTimeInterface $createdAt,
        Currency|string $currency,
        CustomerLimitedDetails|array $customer,
        bool $digitalProductsDelivered,
        array $disputes,
        bool $includesUsage,
        bool $isMultiSubscription,
        bool $isUpdatePaymentMethod,
        array $metadata,
        string $paymentID,
        PaymentProvider|string $paymentProvider,
        array $refunds,
        int $retryAttempt,
        array $servicePeriods,
        int $settlementAmount,
        Currency|string $settlementCurrency,
        array $subscriptionIDs,
        bool $termsAccepted,
        int $totalAmount,
        ?string $cardExpMonth = null,
        ?string $cardExpYear = null,
        ?string $cardHolderName = null,
        CountryCode|string|null $cardIssuingCountry = null,
        ?string $cardLastFour = null,
        ?string $cardNetwork = null,
        ?string $cardType = null,
        ChargeType|string|null $chargeType = null,
        ?string $checkoutSessionID = null,
        ?array $customFieldResponses = null,
        ?string $discountID = null,
        ?array $discounts = null,
        ?string $errorCode = null,
        ?string $errorMessage = null,
        ?string $invoiceID = null,
        ?string $invoiceURL = null,
        ?string $paymentLink = null,
        ?string $paymentMethod = null,
        ?string $paymentMethodID = null,
        ?string $paymentMethodType = null,
        ?array $productCart = null,
        PaymentRefundStatus|string|null $refundStatus = null,
        ?int $settlementFee = null,
        ?int $settlementTax = null,
        IntentStatus|string|null $status = null,
        ?string $subscriptionID = null,
        ?int $tax = null,
        ?\DateTimeInterface $termsAcceptedAt = null,
        ThreeDSFlow|string|null $threeDSFlow = null,
        ThreeDSStatus|string|null $threeDSStatus = null,
        ?string $threeDSVersion = null,
        ?\DateTimeInterface $updatedAt = null,
        ?string $upsellJourneyID = null,
    ): self {
        $self = new self;

        $self['acceptedPolicies'] = $acceptedPolicies;
        $self['billing'] = $billing;
        $self['brandID'] = $brandID;
        $self['businessID'] = $businessID;
        $self['createdAt'] = $createdAt;
        $self['currency'] = $currency;
        $self['customer'] = $customer;
        $self['digitalProductsDelivered'] = $digitalProductsDelivered;
        $self['disputes'] = $disputes;
        $self['includesUsage'] = $includesUsage;
        $self['isMultiSubscription'] = $isMultiSubscription;
        $self['isUpdatePaymentMethod'] = $isUpdatePaymentMethod;
        $self['metadata'] = $metadata;
        $self['paymentID'] = $paymentID;
        $self['paymentProvider'] = $paymentProvider;
        $self['refunds'] = $refunds;
        $self['retryAttempt'] = $retryAttempt;
        $self['servicePeriods'] = $servicePeriods;
        $self['settlementAmount'] = $settlementAmount;
        $self['settlementCurrency'] = $settlementCurrency;
        $self['subscriptionIDs'] = $subscriptionIDs;
        $self['termsAccepted'] = $termsAccepted;
        $self['totalAmount'] = $totalAmount;

        null !== $cardExpMonth && $self['cardExpMonth'] = $cardExpMonth;
        null !== $cardExpYear && $self['cardExpYear'] = $cardExpYear;
        null !== $cardHolderName && $self['cardHolderName'] = $cardHolderName;
        null !== $cardIssuingCountry && $self['cardIssuingCountry'] = $cardIssuingCountry;
        null !== $cardLastFour && $self['cardLastFour'] = $cardLastFour;
        null !== $cardNetwork && $self['cardNetwork'] = $cardNetwork;
        null !== $cardType && $self['cardType'] = $cardType;
        null !== $chargeType && $self['chargeType'] = $chargeType;
        null !== $checkoutSessionID && $self['checkoutSessionID'] = $checkoutSessionID;
        null !== $customFieldResponses && $self['customFieldResponses'] = $customFieldResponses;
        null !== $discountID && $self['discountID'] = $discountID;
        null !== $discounts && $self['discounts'] = $discounts;
        null !== $errorCode && $self['errorCode'] = $errorCode;
        null !== $errorMessage && $self['errorMessage'] = $errorMessage;
        null !== $invoiceID && $self['invoiceID'] = $invoiceID;
        null !== $invoiceURL && $self['invoiceURL'] = $invoiceURL;
        null !== $paymentLink && $self['paymentLink'] = $paymentLink;
        null !== $paymentMethod && $self['paymentMethod'] = $paymentMethod;
        null !== $paymentMethodID && $self['paymentMethodID'] = $paymentMethodID;
        null !== $paymentMethodType && $self['paymentMethodType'] = $paymentMethodType;
        null !== $productCart && $self['productCart'] = $productCart;
        null !== $refundStatus && $self['refundStatus'] = $refundStatus;
        null !== $settlementFee && $self['settlementFee'] = $settlementFee;
        null !== $settlementTax && $self['settlementTax'] = $settlementTax;
        null !== $status && $self['status'] = $status;
        null !== $subscriptionID && $self['subscriptionID'] = $subscriptionID;
        null !== $tax && $self['tax'] = $tax;
        null !== $termsAcceptedAt && $self['termsAcceptedAt'] = $termsAcceptedAt;
        null !== $threeDSFlow && $self['threeDSFlow'] = $threeDSFlow;
        null !== $threeDSStatus && $self['threeDSStatus'] = $threeDSStatus;
        null !== $threeDSVersion && $self['threeDSVersion'] = $threeDSVersion;
        null !== $updatedAt && $self['updatedAt'] = $updatedAt;
        null !== $upsellJourneyID && $self['upsellJourneyID'] = $upsellJourneyID;

        return $self;
    }

    /**
     * The policy links that the customer accepted, one item for each brand. Empty when
     * `terms_accepted` is false.
     *
     * @param list<AcceptedPolicy|AcceptedPolicyShape> $acceptedPolicies
     */
    public function withAcceptedPolicies(array $acceptedPolicies): self
    {
        $self = clone $this;
        $self['acceptedPolicies'] = $acceptedPolicies;

        return $self;
    }

    /**
     * @param BillingAddress|BillingAddressShape $billing
     */
    public function withBilling(BillingAddress|array $billing): self
    {
        $self = clone $this;
        $self['billing'] = $billing;

        return $self;
    }

    /**
     * brand id this payment belongs to.
     */
    public function withBrandID(string $brandID): self
    {
        $self = clone $this;
        $self['brandID'] = $brandID;

        return $self;
    }

    /**
     * Identifier of the business associated with the payment.
     */
    public function withBusinessID(string $businessID): self
    {
        $self = clone $this;
        $self['businessID'] = $businessID;

        return $self;
    }

    /**
     * Timestamp when the payment was created.
     */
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

    /**
     * Whether the digital products purchased in this payment have been delivered.
     */
    public function withDigitalProductsDelivered(
        bool $digitalProductsDelivered
    ): self {
        $self = clone $this;
        $self['digitalProductsDelivered'] = $digitalProductsDelivered;

        return $self;
    }

    /**
     * List of disputes associated with this payment.
     *
     * @param list<Dispute|DisputeShape> $disputes
     */
    public function withDisputes(array $disputes): self
    {
        $self = clone $this;
        $self['disputes'] = $disputes;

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
     * Whether this payment was created solely to update a subscription's
     * payment method (a zero-/setup-amount charge). `false` for normal charges.
     */
    public function withIsUpdatePaymentMethod(bool $isUpdatePaymentMethod): self
    {
        $self = clone $this;
        $self['isUpdatePaymentMethod'] = $isUpdatePaymentMethod;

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

    /**
     * Unique identifier for the payment.
     */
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
     * List of refunds issued for this payment.
     *
     * @param list<RefundListItem|RefundListItemShape> $refunds
     */
    public function withRefunds(array $refunds): self
    {
        $self = clone $this;
        $self['refunds'] = $refunds;

        return $self;
    }

    /**
     * Retry attempt number for subscription renewal payments.
     * `0` for the original payment, `1`+ for each scheduled off-session
     * retry after a failed renewal. Always `0` for non-subscription payments.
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
     * The amount that will be credited to your Dodo balance after currency conversion and processing.
     * Especially relevant for adaptive pricing where the customer's payment currency differs from your settlement currency.
     */
    public function withSettlementAmount(int $settlementAmount): self
    {
        $self = clone $this;
        $self['settlementAmount'] = $settlementAmount;

        return $self;
    }

    /**
     * @param Currency|value-of<Currency> $settlementCurrency
     */
    public function withSettlementCurrency(
        Currency|string $settlementCurrency
    ): self {
        $self = clone $this;
        $self['settlementCurrency'] = $settlementCurrency;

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

    /**
     * True when the customer accepted the policy links of the merchant at checkout. A later
     * payment of the same subscription (a renewal, a retry or a plan change) shows the
     * acceptance of the first payment of the subscription.
     */
    public function withTermsAccepted(bool $termsAccepted): self
    {
        $self = clone $this;
        $self['termsAccepted'] = $termsAccepted;

        return $self;
    }

    /**
     * Total amount charged to the customer including tax, in the currency's smallest unit
     * (e.g. cents for USD, yen for JPY, fils for KWD — see the currency's decimal places).
     */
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
     * Cardholder name.
     */
    public function withCardHolderName(?string $cardHolderName): self
    {
        $self = clone $this;
        $self['cardHolderName'] = $cardHolderName;

        return $self;
    }

    /**
     * ISO country code alpha2 variant.
     *
     * @param CountryCode|value-of<CountryCode> $cardIssuingCountry
     */
    public function withCardIssuingCountry(
        CountryCode|string $cardIssuingCountry
    ): self {
        $self = clone $this;
        $self['cardIssuingCountry'] = $cardIssuingCountry;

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
     * The type of subscription charge that a payment is for.
     *
     * A payment has one invoice, and the invoice has one type. Thus each payment has
     * one charge type. A payment that charges no subscription has no charge type.
     *
     * - `new`: the first payment of one or more subscriptions. A retry of that payment
     *   is also `new`. A cart with new subscriptions and one-time products is `new`.
     *   Read the one-time products from `product_cart`.
     * - `renewal`: a charge at the billing date. A dunning retry and a manual retry of
     *   that charge are also `renewal`. A `renewal` does not always extend the service
     *   period. For example, the usage settlement of a paused subscription is a `renewal`
     *   with `includes_usage` true and no entry in `service_periods`. Examine
     *   `service_periods` before you extend access.
     * - `plan_change`: a charge for a plan change. The change applies now or at the next billing date.
     * - `on_demand`: an on-demand charge of an on-demand subscription.
     *
     * @param ChargeType|value-of<ChargeType> $chargeType
     */
    public function withChargeType(ChargeType|string $chargeType): self
    {
        $self = clone $this;
        $self['chargeType'] = $chargeType;

        return $self;
    }

    /**
     * If payment is made using a checkout session,
     * this field is set to the id of the session.
     */
    public function withCheckoutSessionID(?string $checkoutSessionID): self
    {
        $self = clone $this;
        $self['checkoutSessionID'] = $checkoutSessionID;

        return $self;
    }

    /**
     * Customer's responses to custom fields collected during checkout.
     *
     * @param list<CustomFieldResponse|CustomFieldResponseShape>|null $customFieldResponses
     */
    public function withCustomFieldResponses(?array $customFieldResponses): self
    {
        $self = clone $this;
        $self['customFieldResponses'] = $customFieldResponses;

        return $self;
    }

    /**
     * DEPRECATED: Use discounts instead. Returns the first discount's ID if present.
     */
    public function withDiscountID(?string $discountID): self
    {
        $self = clone $this;
        $self['discountID'] = $discountID;

        return $self;
    }

    /**
     * All stacked discounts applied, ordered by position.
     *
     * @param list<DiscountDetail|DiscountDetailShape>|null $discounts
     */
    public function withDiscounts(?array $discounts): self
    {
        $self = clone $this;
        $self['discounts'] = $discounts;

        return $self;
    }

    /**
     * An error code if the payment failed.
     */
    public function withErrorCode(?string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }

    /**
     * An error message if the payment failed. When `error_code` is a recognised
     * unified code, this is the merchant-facing headline + recommended action
     * (Payment Details copy) rather than the raw connector text.
     */
    public function withErrorMessage(?string $errorMessage): self
    {
        $self = clone $this;
        $self['errorMessage'] = $errorMessage;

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

    /**
     * Checkout URL.
     */
    public function withPaymentLink(?string $paymentLink): self
    {
        $self = clone $this;
        $self['paymentLink'] = $paymentLink;

        return $self;
    }

    /**
     * Payment method used by customer (e.g. "card", "bank_transfer").
     */
    public function withPaymentMethod(?string $paymentMethod): self
    {
        $self = clone $this;
        $self['paymentMethod'] = $paymentMethod;

        return $self;
    }

    /**
     * Identifier of the saved payment method used for this payment, if any.
     */
    public function withPaymentMethodID(?string $paymentMethodID): self
    {
        $self = clone $this;
        $self['paymentMethodID'] = $paymentMethodID;

        return $self;
    }

    /**
     * Specific type of payment method (e.g. "visa", "mastercard").
     */
    public function withPaymentMethodType(?string $paymentMethodType): self
    {
        $self = clone $this;
        $self['paymentMethodType'] = $paymentMethodType;

        return $self;
    }

    /**
     * List of products purchased in a one-time payment.
     *
     * @param list<ProductCart|ProductCartShape>|null $productCart
     */
    public function withProductCart(?array $productCart): self
    {
        $self = clone $this;
        $self['productCart'] = $productCart;

        return $self;
    }

    /**
     * @param PaymentRefundStatus|value-of<PaymentRefundStatus> $refundStatus
     */
    public function withRefundStatus(
        PaymentRefundStatus|string $refundStatus
    ): self {
        $self = clone $this;
        $self['refundStatus'] = $refundStatus;

        return $self;
    }

    /**
     * Dodo's fees for this payment, less any fee credit, in `settlement_currency`. It is null
     * until the fees are posted. Normally they are posted when the payment succeeds. For IC++
     * pricing, it is null until the processor settles the payment. It is also null when a fee
     * row is in another currency, for example the USD BYOP fee of a payment that settles in
     * another currency.
     */
    public function withSettlementFee(?int $settlementFee): self
    {
        $self = clone $this;
        $self['settlementFee'] = $settlementFee;

        return $self;
    }

    /**
     * This represents the portion of settlement_amount that corresponds to taxes collected.
     * Especially relevant for adaptive pricing where the tax component must be tracked separately
     * in your Dodo balance.
     */
    public function withSettlementTax(?int $settlementTax): self
    {
        $self = clone $this;
        $self['settlementTax'] = $settlementTax;

        return $self;
    }

    /**
     * @param IntentStatus|value-of<IntentStatus> $status
     */
    public function withStatus(IntentStatus|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Identifier of the subscription if payment is part of a subscription.
     * A multi-subscription payment leaves this null, because no single
     * subscription owns the payment. Read `subscription_ids` for those.
     */
    public function withSubscriptionID(?string $subscriptionID): self
    {
        $self = clone $this;
        $self['subscriptionID'] = $subscriptionID;

        return $self;
    }

    /**
     * Amount of tax collected in the currency's smallest unit
     * (e.g. cents for USD, yen for JPY, fils for KWD).
     */
    public function withTax(?int $tax): self
    {
        $self = clone $this;
        $self['tax'] = $tax;

        return $self;
    }

    /**
     * The time when the customer accepted the policy links. Null when `terms_accepted` is false.
     */
    public function withTermsAcceptedAt(
        ?\DateTimeInterface $termsAcceptedAt
    ): self {
        $self = clone $this;
        $self['termsAcceptedAt'] = $termsAcceptedAt;

        return $self;
    }

    /**
     * How the cardholder completed the 3DS authentication.
     *
     * @param ThreeDSFlow|value-of<ThreeDSFlow> $threeDSFlow
     */
    public function withThreeDSFlow(ThreeDSFlow|string $threeDSFlow): self
    {
        $self = clone $this;
        $self['threeDSFlow'] = $threeDSFlow;

        return $self;
    }

    /**
     * The result of the 3DS authentication of a card payment, as the processor reports it.
     *
     * @param ThreeDSStatus|value-of<ThreeDSStatus> $threeDSStatus
     */
    public function withThreeDSStatus(ThreeDSStatus|string $threeDSStatus): self
    {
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
     * Timestamp when the payment was last updated.
     */
    public function withUpdatedAt(?\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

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

    /**
     * @param 'Payment' $payloadType
     */
    public function withPayloadType(string $payloadType): self
    {
        $self = clone $this;
        $self['payloadType'] = $payloadType;

        return $self;
    }
}
