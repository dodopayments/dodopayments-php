<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Invoices\CollectionMethod;
use Dodopayments\Payments\OneTimeProductCartItem;
use Dodopayments\Payments\PaymentMethodTypes;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\SubscriptionsRawContract;
use Dodopayments\Subscriptions\AttachAddon;
use Dodopayments\Subscriptions\CancellationFeedback;
use Dodopayments\Subscriptions\OnDemandSubscription;
use Dodopayments\Subscriptions\Subscription;
use Dodopayments\Subscriptions\SubscriptionChangePlanParams;
use Dodopayments\Subscriptions\SubscriptionChangePlanParams\Credit;
use Dodopayments\Subscriptions\SubscriptionChangePlanParams\EffectiveAt;
use Dodopayments\Subscriptions\SubscriptionChangePlanParams\Invoice;
use Dodopayments\Subscriptions\SubscriptionChangePlanParams\OnPaymentFailure;
use Dodopayments\Subscriptions\SubscriptionChangePlanParams\ProrationBillingMode;
use Dodopayments\Subscriptions\SubscriptionChangePlanResponse;
use Dodopayments\Subscriptions\SubscriptionChargeParams;
use Dodopayments\Subscriptions\SubscriptionChargeParams\CustomerBalanceConfig;
use Dodopayments\Subscriptions\SubscriptionChargeResponse;
use Dodopayments\Subscriptions\SubscriptionCreateParams;
use Dodopayments\Subscriptions\SubscriptionGetCreditUsageResponse;
use Dodopayments\Subscriptions\SubscriptionGetUsageHistoryResponse;
use Dodopayments\Subscriptions\SubscriptionListParams;
use Dodopayments\Subscriptions\SubscriptionListParams\BillingCountry;
use Dodopayments\Subscriptions\SubscriptionListParams\Currency;
use Dodopayments\Subscriptions\SubscriptionListParams\PaymentFrequencyInterval;
use Dodopayments\Subscriptions\SubscriptionListParams\SortBy;
use Dodopayments\Subscriptions\SubscriptionListParams\SortOrder;
use Dodopayments\Subscriptions\SubscriptionListParams\Status;
use Dodopayments\Subscriptions\SubscriptionListResponse;
use Dodopayments\Subscriptions\SubscriptionNewResponse;
use Dodopayments\Subscriptions\SubscriptionPreviewChangePlanParams;
use Dodopayments\Subscriptions\SubscriptionPreviewChangePlanResponse;
use Dodopayments\Subscriptions\SubscriptionRetrieveParams;
use Dodopayments\Subscriptions\SubscriptionRetrieveUsageHistoryParams;
use Dodopayments\Subscriptions\SubscriptionStartTrialParams;
use Dodopayments\Subscriptions\SubscriptionStartTrialParams\BillingAddress;
use Dodopayments\Subscriptions\SubscriptionStartTrialResponse;
use Dodopayments\Subscriptions\SubscriptionStatus;
use Dodopayments\Subscriptions\SubscriptionUpdateParams;
use Dodopayments\Subscriptions\SubscriptionUpdateParams\CancelReason;
use Dodopayments\Subscriptions\SubscriptionUpdateParams\CreditEntitlementCart;
use Dodopayments\Subscriptions\SubscriptionUpdateParams\DisableOnDemand;
use Dodopayments\Subscriptions\SubscriptionUpdatePaymentMethodParams;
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
final class SubscriptionsRawService implements SubscriptionsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @deprecated
     *
     * @api
     *
     * @param array{
     *   billing: \Dodopayments\Payments\BillingAddress|BillingAddressShape1,
     *   customer: CustomerRequestShape,
     *   productID: string,
     *   quantity: int,
     *   addons?: list<AttachAddon|AttachAddonShape>|null,
     *   allowedPaymentMethodTypes?: list<PaymentMethodTypes|value-of<PaymentMethodTypes>>|null,
     *   billingCurrency?: value-of<\Dodopayments\Misc\Currency>,
     *   customerBusinessName?: string|null,
     *   discountCode?: string|null,
     *   discountCodes?: list<string>|null,
     *   force3DS?: bool|null,
     *   mandateMinAmountInrPaise?: int|null,
     *   metadata?: array<string,MetadataItemShape>,
     *   onDemand?: OnDemandSubscription|OnDemandSubscriptionShape|null,
     *   oneTimeProductCart?: list<OneTimeProductCartItem|OneTimeProductCartItemShape>|null,
     *   paymentLink?: bool|null,
     *   paymentMethodID?: string|null,
     *   redirectImmediately?: bool,
     *   requirePhoneNumber?: bool,
     *   returnURL?: string|null,
     *   shortLink?: bool|null,
     *   showSavedPaymentMethods?: bool,
     *   taxID?: string|null,
     *   trialPeriodDays?: int|null,
     * }|SubscriptionCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SubscriptionNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|SubscriptionCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SubscriptionCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'subscriptions',
            body: (object) $parsed,
            options: $options,
            convert: SubscriptionNewResponse::class,
        );
    }

    /**
     * @api
     *
     * @param string $subscriptionID Subscription Id
     * @param array{locale?: string}|SubscriptionRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Subscription>
     *
     * @throws APIException
     */
    public function retrieve(
        string $subscriptionID,
        array|SubscriptionRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SubscriptionRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['subscriptions/%1$s', $subscriptionID],
            query: $parsed,
            options: $options,
            convert: Subscription::class,
        );
    }

    /**
     * @api
     *
     * @param string $subscriptionID Subscription Id
     * @param array{
     *   billing?: \Dodopayments\Payments\BillingAddress|BillingAddressShape1|null,
     *   cancelAtNextBillingDate?: bool|null,
     *   cancelReason?: value-of<CancelReason>,
     *   cancellationComment?: string|null,
     *   cancellationFeedback?: value-of<CancellationFeedback>,
     *   creditEntitlementCart?: list<CreditEntitlementCart|CreditEntitlementCartShape>|null,
     *   customerBusinessName?: string|null,
     *   customerName?: string|null,
     *   disableOnDemand?: DisableOnDemand|DisableOnDemandShape|null,
     *   metadata?: array<string,MetadataItemShape>|null,
     *   nextBillingDate?: \DateTimeInterface|null,
     *   pause?: bool|null,
     *   pauseAtNextBillingDate?: bool|null,
     *   resumesAt?: \DateTimeInterface|null,
     *   status?: value-of<SubscriptionStatus>,
     *   subscriptionPeriodCount?: int|null,
     *   subscriptionPeriodInterval?: TimeInterval|value-of<TimeInterval>|null,
     *   taxID?: string|null,
     *   usageThresholdAmount?: int|null,
     *   usageThresholdFailureAction?: UsageThresholdFailureAction|value-of<UsageThresholdFailureAction>|null,
     * }|SubscriptionUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Subscription>
     *
     * @throws APIException
     */
    public function update(
        string $subscriptionID,
        array|SubscriptionUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SubscriptionUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['subscriptions/%1$s', $subscriptionID],
            body: (object) $parsed,
            options: $options,
            convert: Subscription::class,
        );
    }

    /**
     * @api
     *
     * @param array{
     *   billingCountry?: list<BillingCountry|value-of<BillingCountry>>,
     *   brandID?: string,
     *   cancelAtNextBillingDate?: bool,
     *   createdAtGte?: \DateTimeInterface,
     *   createdAtLte?: \DateTimeInterface,
     *   currency?: value-of<Currency>,
     *   customerID?: string,
     *   inTrial?: bool,
     *   locale?: string,
     *   nextBillingDateGte?: \DateTimeInterface,
     *   nextBillingDateLte?: \DateTimeInterface,
     *   pageNumber?: int,
     *   pageSize?: int,
     *   paymentFrequencyInterval?: list<PaymentFrequencyInterval|value-of<PaymentFrequencyInterval>>,
     *   productID?: string,
     *   q?: string,
     *   recurringPreTaxAmountGte?: int,
     *   recurringPreTaxAmountLte?: int,
     *   sortBy?: SortBy|value-of<SortBy>,
     *   sortOrder?: SortOrder|value-of<SortOrder>,
     *   status?: value-of<Status>,
     *   statuses?: list<SubscriptionStatus|value-of<SubscriptionStatus>>,
     * }|SubscriptionListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultPageNumberPagination<SubscriptionListResponse>>
     *
     * @throws APIException
     */
    public function list(
        array|SubscriptionListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SubscriptionListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'subscriptions',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'billingCountry' => 'billing_country',
                    'brandID' => 'brand_id',
                    'cancelAtNextBillingDate' => 'cancel_at_next_billing_date',
                    'createdAtGte' => 'created_at_gte',
                    'createdAtLte' => 'created_at_lte',
                    'customerID' => 'customer_id',
                    'inTrial' => 'in_trial',
                    'nextBillingDateGte' => 'next_billing_date_gte',
                    'nextBillingDateLte' => 'next_billing_date_lte',
                    'pageNumber' => 'page_number',
                    'pageSize' => 'page_size',
                    'paymentFrequencyInterval' => 'payment_frequency_interval',
                    'productID' => 'product_id',
                    'recurringPreTaxAmountGte' => 'recurring_pre_tax_amount_gte',
                    'recurringPreTaxAmountLte' => 'recurring_pre_tax_amount_lte',
                    'sortBy' => 'sort_by',
                    'sortOrder' => 'sort_order',
                ],
            ),
            options: $options,
            convert: SubscriptionListResponse::class,
            page: DefaultPageNumberPagination::class,
        );
    }

    /**
     * @api
     *
     * @param string $subscriptionID Subscription Id
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function cancelChangePlan(
        string $subscriptionID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['subscriptions/%1$s/change-plan/scheduled', $subscriptionID],
            options: $requestOptions,
            convert: null,
        );
    }

    /**
     * @api
     *
     * @param string $subscriptionID Subscription Id
     * @param array{
     *   productID: string,
     *   prorationBillingMode: value-of<ProrationBillingMode>,
     *   quantity: int,
     *   adaptiveCurrencyFeesInclusive?: bool|null,
     *   addons?: list<AttachAddon|AttachAddonShape>|null,
     *   cancelOlderPaymentLink?: bool,
     *   cancelScheduledChangePlan?: bool,
     *   collectViaPaymentLink?: bool,
     *   credit?: Credit|value-of<Credit>|null,
     *   discountCode?: string|null,
     *   discountCodes?: list<string>|null,
     *   effectiveAt?: EffectiveAt|value-of<EffectiveAt>,
     *   invoice?: Invoice|InvoiceShape|null,
     *   metadata?: array<string,MetadataItemShape>|null,
     *   onPaymentFailure?: OnPaymentFailure|value-of<OnPaymentFailure>|null,
     *   returnURL?: string|null,
     * }|SubscriptionChangePlanParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SubscriptionChangePlanResponse>
     *
     * @throws APIException
     */
    public function changePlan(
        string $subscriptionID,
        array|SubscriptionChangePlanParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SubscriptionChangePlanParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['subscriptions/%1$s/change-plan', $subscriptionID],
            body: (object) $parsed,
            options: $options,
            convert: SubscriptionChangePlanResponse::class,
        );
    }

    /**
     * @api
     *
     * @param string $subscriptionID Subscription Id
     * @param array{
     *   productPrice: int,
     *   adaptiveCurrencyFeesInclusive?: bool|null,
     *   customerBalanceConfig?: CustomerBalanceConfig|CustomerBalanceConfigShape|null,
     *   metadata?: array<string,MetadataItemShape>|null,
     *   productCurrency?: value-of<\Dodopayments\Misc\Currency>,
     *   productDescription?: string|null,
     * }|SubscriptionChargeParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SubscriptionChargeResponse>
     *
     * @throws APIException
     */
    public function charge(
        string $subscriptionID,
        array|SubscriptionChargeParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SubscriptionChargeParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['subscriptions/%1$s/charge', $subscriptionID],
            body: (object) $parsed,
            options: $options,
            convert: SubscriptionChargeResponse::class,
        );
    }

    /**
     * @api
     *
     * @param string $subscriptionID Subscription Id
     * @param array{
     *   productID: string,
     *   prorationBillingMode: value-of<SubscriptionPreviewChangePlanParams\ProrationBillingMode>,
     *   quantity: int,
     *   adaptiveCurrencyFeesInclusive?: bool|null,
     *   addons?: list<AttachAddon|AttachAddonShape>|null,
     *   cancelOlderPaymentLink?: bool,
     *   cancelScheduledChangePlan?: bool,
     *   collectViaPaymentLink?: bool,
     *   credit?: SubscriptionPreviewChangePlanParams\Credit|value-of<SubscriptionPreviewChangePlanParams\Credit>|null,
     *   discountCode?: string|null,
     *   discountCodes?: list<string>|null,
     *   effectiveAt?: SubscriptionPreviewChangePlanParams\EffectiveAt|value-of<SubscriptionPreviewChangePlanParams\EffectiveAt>,
     *   invoice?: SubscriptionPreviewChangePlanParams\Invoice|InvoiceShape1|null,
     *   metadata?: array<string,MetadataItemShape>|null,
     *   onPaymentFailure?: SubscriptionPreviewChangePlanParams\OnPaymentFailure|value-of<SubscriptionPreviewChangePlanParams\OnPaymentFailure>|null,
     *   returnURL?: string|null,
     * }|SubscriptionPreviewChangePlanParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SubscriptionPreviewChangePlanResponse>
     *
     * @throws APIException
     */
    public function previewChangePlan(
        string $subscriptionID,
        array|SubscriptionPreviewChangePlanParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SubscriptionPreviewChangePlanParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['subscriptions/%1$s/change-plan/preview', $subscriptionID],
            body: (object) $parsed,
            options: $options,
            convert: SubscriptionPreviewChangePlanResponse::class,
        );
    }

    /**
     * @api
     *
     * @param string $subscriptionID Subscription ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SubscriptionGetCreditUsageResponse>
     *
     * @throws APIException
     */
    public function retrieveCreditUsage(
        string $subscriptionID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['subscriptions/%1$s/credit-usage', $subscriptionID],
            options: $requestOptions,
            convert: SubscriptionGetCreditUsageResponse::class,
        );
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
     * @return BaseResponse<\Dodopayments\Invoices\Invoice>
     *
     * @throws APIException
     */
    public function retrieveUpcomingInvoice(
        string $subscriptionID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['subscriptions/%1$s/upcoming-invoice', $subscriptionID],
            options: $requestOptions,
            convert: \Dodopayments\Invoices\Invoice::class,
        );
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
     * @param array{
     *   endDate?: \DateTimeInterface|null,
     *   meterID?: string|null,
     *   pageNumber?: int|null,
     *   pageSize?: int|null,
     *   startDate?: \DateTimeInterface|null,
     * }|SubscriptionRetrieveUsageHistoryParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultPageNumberPagination<SubscriptionGetUsageHistoryResponse,>,>
     *
     * @throws APIException
     */
    public function retrieveUsageHistory(
        string $subscriptionID,
        array|SubscriptionRetrieveUsageHistoryParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SubscriptionRetrieveUsageHistoryParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['subscriptions/%1$s/usage-history', $subscriptionID],
            query: Util::array_transform_keys(
                $parsed,
                [
                    'endDate' => 'end_date',
                    'meterID' => 'meter_id',
                    'pageNumber' => 'page_number',
                    'pageSize' => 'page_size',
                    'startDate' => 'start_date',
                ],
            ),
            options: $options,
            convert: SubscriptionGetUsageHistoryResponse::class,
            page: DefaultPageNumberPagination::class,
        );
    }

    /**
     * @api
     *
     * Creates an invoice-led subscription and a first invoice for the trial.
     * A free trial gets a paid $0 invoice. A paid trial gets an open invoice for the trial fee,
     * and the subscription starts when the customer pays it.
     * The first invoice after the trial bills the full price at `trial_ends_at`.
     *
     * @param array{
     *   collectionMethod: CollectionMethod|value-of<CollectionMethod>,
     *   currency: value-of<\Dodopayments\Misc\Currency>,
     *   customerID: string,
     *   productID: string,
     *   billingAddress?: BillingAddress|BillingAddressShape|null,
     *   paymentMethodID?: string|null,
     *   paymentTerms?: PaymentTermsShape|null,
     *   quantity?: int,
     *   reviewRequired?: bool,
     *   taxID?: string|null,
     *   trialPeriodDays?: int|null,
     *   idempotencyKey?: string,
     * }|SubscriptionStartTrialParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SubscriptionStartTrialResponse>
     *
     * @throws APIException
     */
    public function startTrial(
        array|SubscriptionStartTrialParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SubscriptionStartTrialParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['idempotencyKey' => 'Idempotency-Key'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'billing/subscriptions',
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: SubscriptionStartTrialResponse::class,
        );
    }

    /**
     * @api
     *
     * For an invoice-led subscription, billing charges the open invoices after the change, so the response has no payment.
     *
     * @param string $subscriptionID Subscription Id
     * @param array{
     *   paymentMethod: PaymentMethodShape
     * }|SubscriptionUpdatePaymentMethodParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SubscriptionUpdatePaymentMethodResponse>
     *
     * @throws APIException
     */
    public function updatePaymentMethod(
        string $subscriptionID,
        array|SubscriptionUpdatePaymentMethodParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SubscriptionUpdatePaymentMethodParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['subscriptions/%1$s/update-payment-method', $subscriptionID],
            body: (object) $parsed['paymentMethod'],
            options: $options,
            convert: SubscriptionUpdatePaymentMethodResponse::class,
        );
    }
}
