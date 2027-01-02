<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Clear;
use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Invoices\CollectionMethod;
use Dodopayments\Misc\Currency;
use Dodopayments\Payments\AttachExistingCustomer;
use Dodopayments\Payments\BillingAddress;
use Dodopayments\Payments\NewCustomer;
use Dodopayments\Payments\OneTimeProductCartItem;
use Dodopayments\Payments\PaymentMethodTypes;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\SubscriptionsContract;
use Dodopayments\Subscriptions\AttachAddon;
use Dodopayments\Subscriptions\CancellationFeedback;
use Dodopayments\Subscriptions\OnDemandSubscription;
use Dodopayments\Subscriptions\Subscription;
use Dodopayments\Subscriptions\SubscriptionChangePlanParams\Credit;
use Dodopayments\Subscriptions\SubscriptionChangePlanParams\EffectiveAt;
use Dodopayments\Subscriptions\SubscriptionChangePlanParams\Invoice;
use Dodopayments\Subscriptions\SubscriptionChangePlanParams\OnPaymentFailure;
use Dodopayments\Subscriptions\SubscriptionChangePlanParams\ProrationBillingMode;
use Dodopayments\Subscriptions\SubscriptionChangePlanResponse;
use Dodopayments\Subscriptions\SubscriptionChargeParams\CustomerBalanceConfig;
use Dodopayments\Subscriptions\SubscriptionChargeResponse;
use Dodopayments\Subscriptions\SubscriptionGetCreditUsageResponse;
use Dodopayments\Subscriptions\SubscriptionGetUsageHistoryResponse;
use Dodopayments\Subscriptions\SubscriptionListParams\BillingCountry;
use Dodopayments\Subscriptions\SubscriptionListParams\PaymentFrequencyInterval;
use Dodopayments\Subscriptions\SubscriptionListParams\SortBy;
use Dodopayments\Subscriptions\SubscriptionListParams\SortOrder;
use Dodopayments\Subscriptions\SubscriptionListParams\Status;
use Dodopayments\Subscriptions\SubscriptionListResponse;
use Dodopayments\Subscriptions\SubscriptionNewResponse;
use Dodopayments\Subscriptions\SubscriptionPreviewChangePlanResponse;
use Dodopayments\Subscriptions\SubscriptionStartTrialParams\PaymentTerms\DueOnReceipt;
use Dodopayments\Subscriptions\SubscriptionStartTrialParams\PaymentTerms\Net;
use Dodopayments\Subscriptions\SubscriptionStartTrialResponse;
use Dodopayments\Subscriptions\SubscriptionStatus;
use Dodopayments\Subscriptions\SubscriptionUpdateParams\CancelReason;
use Dodopayments\Subscriptions\SubscriptionUpdateParams\CreditEntitlementCart;
use Dodopayments\Subscriptions\SubscriptionUpdateParams\DisableOnDemand;
use Dodopayments\Subscriptions\SubscriptionUpdatePaymentMethodParams\PaymentMethod\Existing;
use Dodopayments\Subscriptions\SubscriptionUpdatePaymentMethodParams\PaymentMethod\New_;
use Dodopayments\Subscriptions\SubscriptionUpdatePaymentMethodResponse;
use Dodopayments\Subscriptions\TimeInterval;
use Dodopayments\Subscriptions\UsageThresholdFailureAction;

/**
 * @phpstan-import-type CustomerRequestShape from \Dodopayments\Payments\CustomerRequest
 * @phpstan-import-type OnDemandSubscriptionShape from \Dodopayments\Subscriptions\OnDemandSubscription
 * @phpstan-import-type OneTimeProductCartItemShape from \Dodopayments\Payments\OneTimeProductCartItem
 * @phpstan-import-type CreditEntitlementCartShape from \Dodopayments\Subscriptions\SubscriptionUpdateParams\CreditEntitlementCart
 * @phpstan-import-type DisableOnDemandShape from \Dodopayments\Subscriptions\SubscriptionUpdateParams\DisableOnDemand
 * @phpstan-import-type InvoiceShape from \Dodopayments\Subscriptions\SubscriptionChangePlanParams\Invoice
 * @phpstan-import-type CustomerBalanceConfigShape from \Dodopayments\Subscriptions\SubscriptionChargeParams\CustomerBalanceConfig
 * @phpstan-import-type InvoiceShape from \Dodopayments\Subscriptions\SubscriptionPreviewChangePlanParams\Invoice as InvoiceShape1
 * @phpstan-import-type BillingAddressShape from \Dodopayments\Subscriptions\SubscriptionStartTrialParams\BillingAddress
 * @phpstan-import-type PaymentTermsShape from \Dodopayments\Subscriptions\SubscriptionStartTrialParams\PaymentTerms
 * @phpstan-import-type PaymentMethodShape from \Dodopayments\Subscriptions\SubscriptionUpdatePaymentMethodParams\PaymentMethod
 * @phpstan-import-type BillingAddressShape from \Dodopayments\Payments\BillingAddress as BillingAddressShape1
 * @phpstan-import-type AttachAddonShape from \Dodopayments\Subscriptions\AttachAddon
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class SubscriptionsService implements SubscriptionsContract
{
    /**
     * @api
     */
    public SubscriptionsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new SubscriptionsRawService($client);
    }

    /**
     * @deprecated
     *
     * @api
     *
     * @param BillingAddress|BillingAddressShape1 $billing Billing address information for the subscription
     * @param CustomerRequestShape $customer Customer details for the subscription
     * @param string $productID Unique identifier of the product to subscribe to
     * @param int $quantity Number of units to subscribe for. Must be at least 1.
     * @param list<AttachAddon|AttachAddonShape>|null $addons Attach addons to this subscription
     * @param list<PaymentMethodTypes|value-of<PaymentMethodTypes>>|null $allowedPaymentMethodTypes List of payment methods allowed during checkout.
     *
     * Customers will **never** see payment methods that are **not** in this list.
     * However, adding a method here **does not guarantee** customers will see it.
     * Availability still depends on other factors (e.g., customer location, merchant settings).
     * @param Currency|value-of<Currency>|null $billingCurrency Fix the currency in which the end customer is billed.
     * If Dodo Payments cannot support that currency for this transaction, it will not proceed
     * @param string|null $customerBusinessName Optional business / legal name associated with the tax id. When provided
     * together with a valid tax id for a B2B purchase, this name is rendered
     * on the invoice instead of the customer's personal name.
     * @param string|null $discountCode DEPRECATED: Use discount_codes instead. Cannot be used together with discount_codes.
     * @param list<string>|null $discountCodes Stacked discount codes to apply, in order of application. Max 20.
     * Cannot be used together with discount_code.
     * @param bool|null $force3DS Override merchant default 3DS behaviour for this subscription
     * @param int|null $mandateMinAmountInrPaise Override the merchant-level mandate floor (in INR paise) for INR
     * e-mandates on Indian-card recurring payments. The mandate amount sent to
     * the processor is `max(this_floor, actual_billing_amount)`, so this is
     * effectively the customer-facing authorization ceiling whenever billing is
     * lower. When unset, the merchant setting applies; when that's also unset,
     * the system default of ₹15,000 applies.
     * @param array<string,MetadataItemShape> $metadata Additional metadata for the subscription
     * Defaults to empty if not specified
     * @param OnDemandSubscription|OnDemandSubscriptionShape|null $onDemand
     * @param list<OneTimeProductCartItem|OneTimeProductCartItemShape>|null $oneTimeProductCart List of one time products that will be bundled with the first payment for this subscription
     * @param bool|null $paymentLink If true, generates a payment link.
     * Defaults to false if not specified.
     * @param string|null $paymentMethodID Optional payment method ID to use for this subscription.
     * If provided, customer_id must also be provided (via AttachExistingCustomer).
     * The payment method will be validated for eligibility with the subscription's currency.
     * @param bool $redirectImmediately If true, redirects the customer immediately after payment completion
     * False by default
     * @param bool $requirePhoneNumber If true, the customer's phone number is required to create this subscription.
     * Typically set alongside `payment_link=true` so merchants can enforce phone
     * collection on the hosted payment page. Defaults to false.
     * @param string|null $returnURL Optional URL to redirect after successful subscription creation
     * @param bool|null $shortLink If true, returns a shortened payment link.
     * Defaults to false if not specified.
     * @param bool $showSavedPaymentMethods Display saved payment methods of a returning customer
     * False by default
     * @param string|null $taxID Tax ID in case the payment is B2B. If tax id validation fails the payment creation will fail
     * @param int|null $trialPeriodDays Optional trial period in days
     * If specified, this value overrides the trial period set in the product's price
     * Must be between 0 and 10000 days
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        BillingAddress|array $billing,
        AttachExistingCustomer|array|NewCustomer $customer,
        string $productID,
        int $quantity,
        ?array $addons = null,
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
        RequestOptions|array|null $requestOptions = null,
    ): SubscriptionNewResponse {
        $params = Util::removeNulls(
            [
                'billing' => $billing,
                'customer' => $customer,
                'productID' => $productID,
                'quantity' => $quantity,
                'addons' => $addons,
                'allowedPaymentMethodTypes' => $allowedPaymentMethodTypes,
                'billingCurrency' => $billingCurrency,
                'customerBusinessName' => $customerBusinessName,
                'discountCode' => $discountCode,
                'discountCodes' => $discountCodes,
                'force3DS' => $force3DS,
                'mandateMinAmountInrPaise' => $mandateMinAmountInrPaise,
                'metadata' => $metadata,
                'onDemand' => $onDemand,
                'oneTimeProductCart' => $oneTimeProductCart,
                'paymentLink' => $paymentLink,
                'paymentMethodID' => $paymentMethodID,
                'redirectImmediately' => $redirectImmediately,
                'requirePhoneNumber' => $requirePhoneNumber,
                'returnURL' => $returnURL,
                'shortLink' => $shortLink,
                'showSavedPaymentMethods' => $showSavedPaymentMethods,
                'taxID' => $taxID,
                'trialPeriodDays' => $trialPeriodDays,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $subscriptionID Subscription Id
     * @param string $locale Shows the translated name, description and unit of the catalog entities in this
     * locale. The value must be a code from `GET /locales`, for example `fr`.
     * A field with no translation, an unknown code, or no code shows the base text.
     *
     * Do not send a text from a localized response back in a create or update request.
     * The base text then changes to the translated text.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $subscriptionID,
        ?string $locale = null,
        RequestOptions|array|null $requestOptions = null,
    ): Subscription {
        $params = Util::removeNulls(['locale' => $locale]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($subscriptionID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $subscriptionID Subscription Id
     * @param BillingAddress|BillingAddressShape1|Clear|null $billing
     * @param bool|Clear|null $cancelAtNextBillingDate When set, the subscription will remain active until the end of billing period
     *
     * An on-demand subscription has no next billing date. For it, `true` fails with 400,
     * unless the same request sends `disable_on_demand`. `false` removes a scheduled cancel.
     * To cancel an on-demand subscription now, send `status: cancelled`.
     * @param CancelReason|Clear|value-of<CancelReason>|null $cancelReason
     * @param string|Clear|null $cancellationComment free-text cancellation comment (only valid when cancelling or scheduling cancellation)
     * @param CancellationFeedback|Clear|value-of<CancellationFeedback>|null $cancellationFeedback customer-supplied churn reason (only valid when cancelling or scheduling cancellation)
     * @param list<CreditEntitlementCart|CreditEntitlementCartShape>|Clear|null $creditEntitlementCart Update credit entitlement cart settings
     * @param string|Clear|null $customerBusinessName Optional business / legal name associated with the tax id. When provided
     * together with a valid tax id for a B2B subscription, this name is rendered
     * on the invoice instead of the customer's personal name. Send `null` to
     * explicitly clear the business name.
     * @param DisableOnDemand|DisableOnDemandShape|Clear|null $disableOnDemand
     * @param Clear|array<string,MetadataItemShape>|null $metadata Arbitrary key-value metadata. Values can be string, integer, number, or boolean.
     * @param bool|Clear|null $pause Removed. Use `status: paused` to pause and `status: active` to resume.
     * This field always fails with 422, so a caller still on it gets a loud
     * error instead of a silent no-op.
     * @param bool|Clear|null $pauseAtNextBillingDate `true` pauses the subscription at `next_billing_date`, the end of the paid period.
     * `false` removes the scheduled pause and its resume date. Send it alone, or with
     * `resumes_at`.
     * @param \DateTimeInterface|Clear|null $resumesAt The date of the automatic resume. On the resume date, the subscription becomes
     * `active` again and starts a new period. `null` removes the date. No field keeps the
     * current value.
     *
     * Send it with `pause_at_next_billing_date: true`, with `status: paused`, or alone for a
     * subscription that is paused or has a scheduled pause.
     * @param SubscriptionStatus|Clear|value-of<SubscriptionStatus>|null $status Set to `cancelled` to cancel the subscription. See `cancel_reason`,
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
     * @param int|Clear|null $subscriptionPeriodCount New number of `subscription_period_interval` units the subscription
     * entitlement should span. Used together with `subscription_period_interval`
     * to extend the subscription period. The resulting period must not be
     * shorter than the current one (this endpoint only extends).
     * @param TimeInterval|Clear|value-of<TimeInterval>|null $subscriptionPeriodInterval New interval unit for the subscription period. When changing the period,
     * this may be supplied alongside `subscription_period_count`; if omitted the
     * existing interval is retained.
     * @param int|Clear|null $usageThresholdAmount When the unbilled usage reaches this amount, Dodo Payments charges the unbilled usage at
     * once. Represented in the lowest denomination of the subscription currency. `null` removes
     * the usage threshold. No field keeps the current value.
     * @param UsageThresholdFailureAction|Clear|value-of<UsageThresholdFailureAction>|null $usageThresholdFailureAction The subscription status after a failed threshold payment. The subscription must have a
     * usage threshold. No field keeps the current value.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $subscriptionID,
        BillingAddress|array|Clear|null $billing = null,
        bool|Clear|null $cancelAtNextBillingDate = null,
        CancelReason|Clear|string|null $cancelReason = null,
        string|Clear|null $cancellationComment = null,
        CancellationFeedback|Clear|string|null $cancellationFeedback = null,
        array|Clear|null $creditEntitlementCart = null,
        string|Clear|null $customerBusinessName = null,
        string|Clear|null $customerName = null,
        DisableOnDemand|array|Clear|null $disableOnDemand = null,
        Clear|array|null $metadata = null,
        \DateTimeInterface|Clear|null $nextBillingDate = null,
        bool|Clear|null $pause = null,
        bool|Clear|null $pauseAtNextBillingDate = null,
        \DateTimeInterface|Clear|null $resumesAt = null,
        SubscriptionStatus|Clear|string|null $status = null,
        int|Clear|null $subscriptionPeriodCount = null,
        TimeInterval|Clear|string|null $subscriptionPeriodInterval = null,
        string|Clear|null $taxID = null,
        int|Clear|null $usageThresholdAmount = null,
        UsageThresholdFailureAction|Clear|string|null $usageThresholdFailureAction = null,
        RequestOptions|array|null $requestOptions = null,
    ): Subscription {
        $params = Util::removeNulls(
            [
                'billing' => $billing,
                'cancelAtNextBillingDate' => $cancelAtNextBillingDate,
                'cancelReason' => $cancelReason,
                'cancellationComment' => $cancellationComment,
                'cancellationFeedback' => $cancellationFeedback,
                'creditEntitlementCart' => $creditEntitlementCart,
                'customerBusinessName' => $customerBusinessName,
                'customerName' => $customerName,
                'disableOnDemand' => $disableOnDemand,
                'metadata' => $metadata,
                'nextBillingDate' => $nextBillingDate,
                'pause' => $pause,
                'pauseAtNextBillingDate' => $pauseAtNextBillingDate,
                'resumesAt' => $resumesAt,
                'status' => $status,
                'subscriptionPeriodCount' => $subscriptionPeriodCount,
                'subscriptionPeriodInterval' => $subscriptionPeriodInterval,
                'taxID' => $taxID,
                'usageThresholdAmount' => $usageThresholdAmount,
                'usageThresholdFailureAction' => $usageThresholdFailureAction,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($subscriptionID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param list<BillingCountry|value-of<BillingCountry>> $billingCountry Filter by the billing country. Each subscription in the list has one of these countries.
     * @param string $brandID filter by Brand id
     * @param bool $cancelAtNextBillingDate Filter by cancel_at_next_billing_date (subscriptions scheduled for cancellation)
     * @param \DateTimeInterface $createdAtGte Get events after this created time
     * @param \DateTimeInterface $createdAtLte Get events created before this time
     * @param \Dodopayments\Subscriptions\SubscriptionListParams\Currency|value-of<\Dodopayments\Subscriptions\SubscriptionListParams\Currency> $currency Filter by currency
     * @param string $customerID Filter by customer id
     * @param bool $inTrial Filter by the trial. `true` gives the subscriptions with a trial that runs now: `status`
     * is `active` and `trial_end` is after the current time. `false` gives all other
     * subscriptions. For a business with a very large number of subscriptions, `false` can use
     * all of the time of a list query. Then add a filter, for example `created_at_gte`.
     * @param string $locale Shows the translated name, description and unit of the catalog entities in this
     * locale. The value must be a code from `GET /locales`, for example `fr`.
     * A field with no translation, an unknown code, or no code shows the base text.
     *
     * Do not send a text from a localized response back in a create or update request.
     * The base text then changes to the translated text.
     * @param \DateTimeInterface $nextBillingDateGte Get the subscriptions with a next billing date at or after this time
     * @param \DateTimeInterface $nextBillingDateLte Get the subscriptions with a next billing date at or before this time
     * @param int $pageNumber Page number default is 0
     * @param int $pageSize Page size default is 10 max is 100
     * @param list<PaymentFrequencyInterval|value-of<PaymentFrequencyInterval>> $paymentFrequencyInterval Filter by the payment interval, for example `Month` or `Year`. Each subscription in
     * the list has one of these intervals.
     * @param string $productID Filter by product id
     * @param string $q Find the subscriptions that contain this text in the subscription id, the metadata, or
     * the id, name or email of the customer. The text has 3 to 100 characters.
     * @param int $recurringPreTaxAmountGte get the subscriptions with a `recurring_pre_tax_amount` that is equal to or more than
     * this value, in the smallest unit of the subscription currency
     * @param int $recurringPreTaxAmountLte get the subscriptions with a `recurring_pre_tax_amount` that is equal to or less than
     * this value, in the smallest unit of the subscription currency
     * @param SortBy|value-of<SortBy> $sortBy The field that sets the order of the list. The default is `created_at`.
     * `amount` compares `recurring_pre_tax_amount`, and it needs a `currency` filter.
     * Subscriptions with the same value are in `created_at` order, then in
     * `subscription_id` order. These orders also follow `sort_order`.
     * @param SortOrder|value-of<SortOrder> $sortOrder The direction of the sort. The default is `desc`.
     * @param Status|value-of<Status> $status Filter by status
     * @param list<SubscriptionStatus|value-of<SubscriptionStatus>> $statuses Filter by more than one status. Each subscription in the list has one of these
     * statuses. With `status`, each subscription must also have that status.
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultPageNumberPagination<SubscriptionListResponse>
     *
     * @throws APIException
     */
    public function list(
        ?array $billingCountry = null,
        ?string $brandID = null,
        ?bool $cancelAtNextBillingDate = null,
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        \Dodopayments\Subscriptions\SubscriptionListParams\Currency|string|null $currency = null,
        ?string $customerID = null,
        ?bool $inTrial = null,
        ?string $locale = null,
        ?\DateTimeInterface $nextBillingDateGte = null,
        ?\DateTimeInterface $nextBillingDateLte = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        ?array $paymentFrequencyInterval = null,
        ?string $productID = null,
        ?string $q = null,
        ?int $recurringPreTaxAmountGte = null,
        ?int $recurringPreTaxAmountLte = null,
        SortBy|string|null $sortBy = null,
        SortOrder|string|null $sortOrder = null,
        Status|string|null $status = null,
        ?array $statuses = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultPageNumberPagination {
        $params = Util::removeNulls(
            [
                'billingCountry' => $billingCountry,
                'brandID' => $brandID,
                'cancelAtNextBillingDate' => $cancelAtNextBillingDate,
                'createdAtGte' => $createdAtGte,
                'createdAtLte' => $createdAtLte,
                'currency' => $currency,
                'customerID' => $customerID,
                'inTrial' => $inTrial,
                'locale' => $locale,
                'nextBillingDateGte' => $nextBillingDateGte,
                'nextBillingDateLte' => $nextBillingDateLte,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
                'paymentFrequencyInterval' => $paymentFrequencyInterval,
                'productID' => $productID,
                'q' => $q,
                'recurringPreTaxAmountGte' => $recurringPreTaxAmountGte,
                'recurringPreTaxAmountLte' => $recurringPreTaxAmountLte,
                'sortBy' => $sortBy,
                'sortOrder' => $sortOrder,
                'status' => $status,
                'statuses' => $statuses,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $subscriptionID Subscription Id
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function cancelChangePlan(
        string $subscriptionID,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->cancelChangePlan($subscriptionID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $subscriptionID Subscription Id
     * @param string $productID Unique identifier of the product to subscribe to
     * @param ProrationBillingMode|value-of<ProrationBillingMode> $prorationBillingMode Proration Billing Mode
     * @param int $quantity Number of units to subscribe for. Must be at least 1.
     * @param bool|null $adaptiveCurrencyFeesInclusive Whether adaptive currency fees should be included in the price (true) or added on top (false).
     * If not specified, uses the subscription's stored setting.
     * @param list<AttachAddon|AttachAddonShape>|null $addons Addons for the new plan.
     * Note : Leaving this empty would remove any existing addons
     * @param bool $cancelOlderPaymentLink Cancel the payment link of a pending plan change, so that this change
     * can replace it.
     *
     * The link is cancelled only if the customer has not started to pay. A
     * paid or in-progress payment gives a `409`. A failed cancel gives a
     * `503`, and a retry is safe.
     *
     * The request is validated before the cancel. A later failure, for example
     * an amount below the minimum, leaves the subscription on its current plan
     * with no open link. A retry is safe.
     *
     * The preview route shares this request body and ignores this field.
     * @param bool $cancelScheduledChangePlan Replace a scheduled plan change with this one.
     *
     * The scheduled change is cancelled by the transaction that applies this
     * change. A change that never applies leaves the schedule in place.
     *
     * `effective_at: next_billing_date` is allowed. The new schedule then
     * replaces the old one in the request transaction.
     *
     * A pending plan change still gets a `409`. This field does not affect it.
     *
     * The preview route shares this request body, so a preview that sets this
     * field also passes the scheduled-change `409`.
     * @param bool $collectViaPaymentLink Collect the plan-change amount with a payment link. The customer then
     * pays on a checkout page.
     *
     * The business needs the `allow_plan_change_via_payment_link` capability.
     * The request needs `effective_at: immediately`. The request also needs
     * `on_payment_failure: prevent_change`.
     *
     * The preview route shares this request body and ignores this field.
     * @param Credit|value-of<Credit>|null $credit Where a downgrade credit goes. Only invoice-led subscriptions read it.
     * The default is `customer_balance`.
     * @param string|null $discountCode DEPRECATED: Use discount_codes instead. Cannot be used together with discount_codes.
     * @param list<string>|null $discountCodes Stacked discount codes to apply to the new plan. Max 20.
     * Cannot be used together with discount_code.
     * If provided, replaces any existing discount codes.
     * Empty array removes all discounts.
     * If not provided (None), existing discounts with preserve_on_plan_change=true are preserved.
     * @param EffectiveAt|value-of<EffectiveAt> $effectiveAt When to apply the plan change.
     * - `immediately` (default): Apply the plan change right away
     * - `next_billing_date`: Schedule the change for the next billing date
     * @param Invoice|InvoiceShape|null $invoice The invoice of a plan change billed now. Only invoice-led subscriptions read it.
     * @param array<string,MetadataItemShape>|null $metadata Metadata for the payment. If not passed, the metadata of the subscription will be taken
     * @param OnPaymentFailure|value-of<OnPaymentFailure>|null $onPaymentFailure Controls behavior when the plan change payment fails.
     * - `prevent_change`: Keep subscription on current plan until payment succeeds
     * - `apply_change` (default): Apply plan change immediately regardless of payment outcome
     *
     * With `effective_at: next_billing_date`, the plan change payment replaces the renewal payment.
     * If that payment fails with `prevent_change`, the plan change is cancelled.
     * The subscription then renews on the current plan, with the usual payment retries.
     *
     * If not specified, uses the business-level default setting.
     * @param string|null $returnURL The URL that receives the customer after they pay the payment link.
     * Needs `collect_via_payment_link: true`. Without it, the request gets a
     * `422`. A change that collects no money issues no link and does not use
     * the URL. The preview route validates this field but does not use it.
     *
     * The redirect adds `subscription_id`, `payment_id` and `status`. The
     * `status` value is the status of the plan-change payment. It is not the
     * status of the subscription. When that payment fails, the subscription
     * stays active on its current plan. To try again, call this endpoint
     * again to get a new link. The new plan can apply after the redirect,
     * when the payment webhook arrives.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function changePlan(
        string $subscriptionID,
        string $productID,
        ProrationBillingMode|string $prorationBillingMode,
        int $quantity,
        ?bool $adaptiveCurrencyFeesInclusive = null,
        ?array $addons = null,
        ?bool $cancelOlderPaymentLink = null,
        ?bool $cancelScheduledChangePlan = null,
        ?bool $collectViaPaymentLink = null,
        Credit|string|null $credit = null,
        ?string $discountCode = null,
        ?array $discountCodes = null,
        EffectiveAt|string|null $effectiveAt = null,
        Invoice|array|null $invoice = null,
        ?array $metadata = null,
        OnPaymentFailure|string|null $onPaymentFailure = null,
        ?string $returnURL = null,
        RequestOptions|array|null $requestOptions = null,
    ): SubscriptionChangePlanResponse {
        $params = Util::removeNulls(
            [
                'productID' => $productID,
                'prorationBillingMode' => $prorationBillingMode,
                'quantity' => $quantity,
                'adaptiveCurrencyFeesInclusive' => $adaptiveCurrencyFeesInclusive,
                'addons' => $addons,
                'cancelOlderPaymentLink' => $cancelOlderPaymentLink,
                'cancelScheduledChangePlan' => $cancelScheduledChangePlan,
                'collectViaPaymentLink' => $collectViaPaymentLink,
                'credit' => $credit,
                'discountCode' => $discountCode,
                'discountCodes' => $discountCodes,
                'effectiveAt' => $effectiveAt,
                'invoice' => $invoice,
                'metadata' => $metadata,
                'onPaymentFailure' => $onPaymentFailure,
                'returnURL' => $returnURL,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->changePlan($subscriptionID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $subscriptionID Subscription Id
     * @param int $productPrice The product price. Represented in the lowest denomination of the currency (e.g., cents for USD).
     * For example, to charge $1.00, pass `100`.
     * @param bool|null $adaptiveCurrencyFeesInclusive Whether adaptive currency fees should be included in the product_price (true) or added on top (false).
     * This field is ignored if adaptive pricing is not enabled for the business.
     * @param CustomerBalanceConfig|CustomerBalanceConfigShape|null $customerBalanceConfig Specify how customer balance is used for the payment
     * @param array<string,MetadataItemShape>|null $metadata Metadata for the payment. If not passed, the metadata of the subscription will be taken
     * @param Currency|value-of<Currency>|null $productCurrency Optional currency of the product price. If not specified, defaults to the currency of the product.
     * @param string|null $productDescription Optional product description override for billing and line items.
     * If not specified, the stored description of the product will be used.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function charge(
        string $subscriptionID,
        int $productPrice,
        ?bool $adaptiveCurrencyFeesInclusive = null,
        CustomerBalanceConfig|array|null $customerBalanceConfig = null,
        ?array $metadata = null,
        Currency|string|null $productCurrency = null,
        ?string $productDescription = null,
        RequestOptions|array|null $requestOptions = null,
    ): SubscriptionChargeResponse {
        $params = Util::removeNulls(
            [
                'productPrice' => $productPrice,
                'adaptiveCurrencyFeesInclusive' => $adaptiveCurrencyFeesInclusive,
                'customerBalanceConfig' => $customerBalanceConfig,
                'metadata' => $metadata,
                'productCurrency' => $productCurrency,
                'productDescription' => $productDescription,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->charge($subscriptionID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $subscriptionID Subscription Id
     * @param string $productID Unique identifier of the product to subscribe to
     * @param \Dodopayments\Subscriptions\SubscriptionPreviewChangePlanParams\ProrationBillingMode|value-of<\Dodopayments\Subscriptions\SubscriptionPreviewChangePlanParams\ProrationBillingMode> $prorationBillingMode Proration Billing Mode
     * @param int $quantity Number of units to subscribe for. Must be at least 1.
     * @param bool|null $adaptiveCurrencyFeesInclusive Whether adaptive currency fees should be included in the price (true) or added on top (false).
     * If not specified, uses the subscription's stored setting.
     * @param list<AttachAddon|AttachAddonShape>|null $addons Addons for the new plan.
     * Note : Leaving this empty would remove any existing addons
     * @param bool $cancelOlderPaymentLink Cancel the payment link of a pending plan change, so that this change
     * can replace it.
     *
     * The link is cancelled only if the customer has not started to pay. A
     * paid or in-progress payment gives a `409`. A failed cancel gives a
     * `503`, and a retry is safe.
     *
     * The request is validated before the cancel. A later failure, for example
     * an amount below the minimum, leaves the subscription on its current plan
     * with no open link. A retry is safe.
     *
     * The preview route shares this request body and ignores this field.
     * @param bool $cancelScheduledChangePlan Replace a scheduled plan change with this one.
     *
     * The scheduled change is cancelled by the transaction that applies this
     * change. A change that never applies leaves the schedule in place.
     *
     * `effective_at: next_billing_date` is allowed. The new schedule then
     * replaces the old one in the request transaction.
     *
     * A pending plan change still gets a `409`. This field does not affect it.
     *
     * The preview route shares this request body, so a preview that sets this
     * field also passes the scheduled-change `409`.
     * @param bool $collectViaPaymentLink Collect the plan-change amount with a payment link. The customer then
     * pays on a checkout page.
     *
     * The business needs the `allow_plan_change_via_payment_link` capability.
     * The request needs `effective_at: immediately`. The request also needs
     * `on_payment_failure: prevent_change`.
     *
     * The preview route shares this request body and ignores this field.
     * @param \Dodopayments\Subscriptions\SubscriptionPreviewChangePlanParams\Credit|value-of<\Dodopayments\Subscriptions\SubscriptionPreviewChangePlanParams\Credit>|null $credit Where a downgrade credit goes. Only invoice-led subscriptions read it.
     * The default is `customer_balance`.
     * @param string|null $discountCode DEPRECATED: Use discount_codes instead. Cannot be used together with discount_codes.
     * @param list<string>|null $discountCodes Stacked discount codes to apply to the new plan. Max 20.
     * Cannot be used together with discount_code.
     * If provided, replaces any existing discount codes.
     * Empty array removes all discounts.
     * If not provided (None), existing discounts with preserve_on_plan_change=true are preserved.
     * @param \Dodopayments\Subscriptions\SubscriptionPreviewChangePlanParams\EffectiveAt|value-of<\Dodopayments\Subscriptions\SubscriptionPreviewChangePlanParams\EffectiveAt> $effectiveAt When to apply the plan change.
     * - `immediately` (default): Apply the plan change right away
     * - `next_billing_date`: Schedule the change for the next billing date
     * @param \Dodopayments\Subscriptions\SubscriptionPreviewChangePlanParams\Invoice|InvoiceShape1|null $invoice The invoice of a plan change billed now. Only invoice-led subscriptions read it.
     * @param array<string,MetadataItemShape>|null $metadata Metadata for the payment. If not passed, the metadata of the subscription will be taken
     * @param \Dodopayments\Subscriptions\SubscriptionPreviewChangePlanParams\OnPaymentFailure|value-of<\Dodopayments\Subscriptions\SubscriptionPreviewChangePlanParams\OnPaymentFailure>|null $onPaymentFailure Controls behavior when the plan change payment fails.
     * - `prevent_change`: Keep subscription on current plan until payment succeeds
     * - `apply_change` (default): Apply plan change immediately regardless of payment outcome
     *
     * With `effective_at: next_billing_date`, the plan change payment replaces the renewal payment.
     * If that payment fails with `prevent_change`, the plan change is cancelled.
     * The subscription then renews on the current plan, with the usual payment retries.
     *
     * If not specified, uses the business-level default setting.
     * @param string|null $returnURL The URL that receives the customer after they pay the payment link.
     * Needs `collect_via_payment_link: true`. Without it, the request gets a
     * `422`. A change that collects no money issues no link and does not use
     * the URL. The preview route validates this field but does not use it.
     *
     * The redirect adds `subscription_id`, `payment_id` and `status`. The
     * `status` value is the status of the plan-change payment. It is not the
     * status of the subscription. When that payment fails, the subscription
     * stays active on its current plan. To try again, call this endpoint
     * again to get a new link. The new plan can apply after the redirect,
     * when the payment webhook arrives.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function previewChangePlan(
        string $subscriptionID,
        string $productID,
        \Dodopayments\Subscriptions\SubscriptionPreviewChangePlanParams\ProrationBillingMode|string $prorationBillingMode,
        int $quantity,
        ?bool $adaptiveCurrencyFeesInclusive = null,
        ?array $addons = null,
        ?bool $cancelOlderPaymentLink = null,
        ?bool $cancelScheduledChangePlan = null,
        ?bool $collectViaPaymentLink = null,
        \Dodopayments\Subscriptions\SubscriptionPreviewChangePlanParams\Credit|string|null $credit = null,
        ?string $discountCode = null,
        ?array $discountCodes = null,
        \Dodopayments\Subscriptions\SubscriptionPreviewChangePlanParams\EffectiveAt|string|null $effectiveAt = null,
        \Dodopayments\Subscriptions\SubscriptionPreviewChangePlanParams\Invoice|array|null $invoice = null,
        ?array $metadata = null,
        \Dodopayments\Subscriptions\SubscriptionPreviewChangePlanParams\OnPaymentFailure|string|null $onPaymentFailure = null,
        ?string $returnURL = null,
        RequestOptions|array|null $requestOptions = null,
    ): SubscriptionPreviewChangePlanResponse {
        $params = Util::removeNulls(
            [
                'productID' => $productID,
                'prorationBillingMode' => $prorationBillingMode,
                'quantity' => $quantity,
                'adaptiveCurrencyFeesInclusive' => $adaptiveCurrencyFeesInclusive,
                'addons' => $addons,
                'cancelOlderPaymentLink' => $cancelOlderPaymentLink,
                'cancelScheduledChangePlan' => $cancelScheduledChangePlan,
                'collectViaPaymentLink' => $collectViaPaymentLink,
                'credit' => $credit,
                'discountCode' => $discountCode,
                'discountCodes' => $discountCodes,
                'effectiveAt' => $effectiveAt,
                'invoice' => $invoice,
                'metadata' => $metadata,
                'onPaymentFailure' => $onPaymentFailure,
                'returnURL' => $returnURL,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->previewChangePlan($subscriptionID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $subscriptionID Subscription ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveCreditUsage(
        string $subscriptionID,
        RequestOptions|array|null $requestOptions = null
    ): SubscriptionGetCreditUsageResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveCreditUsage($subscriptionID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Prices the next cycle invoice of an invoice-led subscription. The invoice ID in the
     * response is not stored, so the response has no allowed actions and no editable fields.
     *
     * @param string $subscriptionID Subscription ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveUpcomingInvoice(
        string $subscriptionID,
        RequestOptions|array|null $requestOptions = null
    ): \Dodopayments\Invoices\Invoice {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveUpcomingInvoice($subscriptionID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Get detailed usage history for a subscription that includes usage-based billing (metered components).
     * This endpoint provides insights into customer usage patterns and billing calculations over time.
     *
     * ## What You'll Get:
     * - **Billing periods**: Each item represents a billing cycle with start and end dates
     * - **Meter usage**: Detailed breakdown of usage for each meter configured on the subscription
     * - **Usage calculations**: Total units consumed, free threshold units, and chargeable units
     * - **Historical tracking**: Complete audit trail of usage-based charges
     *
     * ## Use Cases:
     * - **Customer support**: Investigate billing questions and usage discrepancies
     * - **Usage analytics**: Analyze customer consumption patterns over time
     * - **Billing transparency**: Provide customers with detailed usage breakdowns
     * - **Revenue optimization**: Identify usage trends to optimize pricing strategies
     *
     * ## Filtering Options:
     * - **Date range filtering**: Get usage history for specific time periods
     * - **Meter-specific filtering**: Focus on usage for a particular meter
     * - **Pagination**: Navigate through large usage histories efficiently
     *
     * ## Important Notes:
     * - Only returns data for subscriptions with usage-based (metered) components
     * - Usage history is organized by billing periods (subscription cycles)
     * - Free threshold units are calculated and displayed separately from chargeable units
     * - Historical data is preserved even if meter configurations change
     *
     * ## Example Query Patterns:
     * - Get last 3 months: `?start_date=2024-01-01T00:00:00Z&end_date=2024-03-31T23:59:59Z`
     * - Filter by meter: `?meter_id=mtr_api_requests`
     * - Paginate results: `?page_size=20&page_number=1`
     * - Recent usage: `?start_date=2024-03-01T00:00:00Z` (from March 1st to now)
     *
     * @param string $subscriptionID Unique subscription identifier
     * @param \DateTimeInterface|null $endDate Filter by end date (inclusive)
     * @param string|null $meterID Filter by specific meter ID
     * @param int|null $pageNumber Page number (default: 0)
     * @param int|null $pageSize Page size (default: 10, max: 100)
     * @param \DateTimeInterface|null $startDate Filter by start date (inclusive)
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultPageNumberPagination<SubscriptionGetUsageHistoryResponse>
     *
     * @throws APIException
     */
    public function retrieveUsageHistory(
        string $subscriptionID,
        ?\DateTimeInterface $endDate = null,
        ?string $meterID = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        ?\DateTimeInterface $startDate = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultPageNumberPagination {
        $params = Util::removeNulls(
            [
                'endDate' => $endDate,
                'meterID' => $meterID,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
                'startDate' => $startDate,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveUsageHistory($subscriptionID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Creates an invoice-led subscription and a first invoice for the trial.
     * A free trial gets a paid $0 invoice. A paid trial gets an open invoice for the trial fee,
     * and the subscription starts when the customer pays it.
     * The first invoice after the trial bills the full price at `trial_ends_at`.
     *
     * @param CollectionMethod|value-of<CollectionMethod> $collectionMethod Body param
     * @param Currency|value-of<Currency> $currency Body param
     * @param string $customerID Body param
     * @param string $productID body param: A recurring product
     * @param \Dodopayments\Subscriptions\SubscriptionStartTrialParams\BillingAddress|BillingAddressShape|null $billingAddress body param: The billing address of an invoice request
     * @param string|null $paymentMethodID Body param: A saved card of the customer. Automatic charge needs it.
     * @param PaymentTermsShape|null $paymentTerms body param: The terms of the trial fee invoice and of the invoices after the trial
     * @param int $quantity Body param
     * @param bool $reviewRequired body param: `true` keeps each renewal draft for review before it finalises
     * @param string|null $taxID Body param
     * @param int|null $trialPeriodDays Body param: 1 to 730 days. When this is not set, the product trial applies and the trial misuse check runs.
     * @param string $idempotencyKey Header param: A key of 1 to 255 characters. A repeat with the same key returns the first trial.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function startTrial(
        CollectionMethod|string $collectionMethod,
        Currency|string $currency,
        string $customerID,
        string $productID,
        \Dodopayments\Subscriptions\SubscriptionStartTrialParams\BillingAddress|array|null $billingAddress = null,
        ?string $paymentMethodID = null,
        DueOnReceipt|array|Net|null $paymentTerms = null,
        ?int $quantity = null,
        ?bool $reviewRequired = null,
        ?string $taxID = null,
        ?int $trialPeriodDays = null,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): SubscriptionStartTrialResponse {
        $params = Util::removeNulls(
            [
                'collectionMethod' => $collectionMethod,
                'currency' => $currency,
                'customerID' => $customerID,
                'productID' => $productID,
                'billingAddress' => $billingAddress,
                'paymentMethodID' => $paymentMethodID,
                'paymentTerms' => $paymentTerms,
                'quantity' => $quantity,
                'reviewRequired' => $reviewRequired,
                'taxID' => $taxID,
                'trialPeriodDays' => $trialPeriodDays,
                'idempotencyKey' => $idempotencyKey,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->startTrial(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * For an invoice-led subscription, billing charges the open invoices after the change, so the response has no payment.
     *
     * @param string $subscriptionID Subscription Id
     * @param PaymentMethodShape $paymentMethod
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updatePaymentMethod(
        string $subscriptionID,
        New_|array|Existing $paymentMethod,
        RequestOptions|array|null $requestOptions = null,
    ): SubscriptionUpdatePaymentMethodResponse {
        $params = Util::removeNulls(['paymentMethod' => $paymentMethod]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->updatePaymentMethod($subscriptionID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
