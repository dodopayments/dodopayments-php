<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Payments\BillingAddress;
use Dodopayments\Payments\IntentStatus;
use Dodopayments\Payments\ManualRetry;
use Dodopayments\Payments\ManualRetryState;
use Dodopayments\Payments\OneTimeProductCartItem;
use Dodopayments\Payments\Payment;
use Dodopayments\Payments\PaymentCreateParams;
use Dodopayments\Payments\PaymentGetLineItemsResponse;
use Dodopayments\Payments\PaymentListParams;
use Dodopayments\Payments\PaymentListParams\BillingCountry;
use Dodopayments\Payments\PaymentListParams\Currency;
use Dodopayments\Payments\PaymentListParams\SortBy;
use Dodopayments\Payments\PaymentListParams\SortOrder;
use Dodopayments\Payments\PaymentListParams\Status;
use Dodopayments\Payments\PaymentListResponse;
use Dodopayments\Payments\PaymentMethodTypes;
use Dodopayments\Payments\PaymentNewResponse;
use Dodopayments\Payments\PaymentRetrieveLineItemsParams;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\PaymentsRawContract;

/**
 * @phpstan-import-type BillingAddressShape from \Dodopayments\Payments\BillingAddress
 * @phpstan-import-type CustomerRequestShape from \Dodopayments\Payments\CustomerRequest
 * @phpstan-import-type OneTimeProductCartItemShape from \Dodopayments\Payments\OneTimeProductCartItem
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class PaymentsRawService implements PaymentsRawContract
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
     *   billing: BillingAddress|BillingAddressShape,
     *   customer: CustomerRequestShape,
     *   productCart: list<OneTimeProductCartItem|OneTimeProductCartItemShape>,
     *   adaptiveCurrencyFeesInclusive?: bool|null,
     *   allowUpsell?: bool|null,
     *   allowedPaymentMethodTypes?: list<PaymentMethodTypes|value-of<PaymentMethodTypes>>|null,
     *   billingCurrency?: value-of<\Dodopayments\Misc\Currency>,
     *   customerBusinessName?: string|null,
     *   discountCode?: string|null,
     *   discountCodes?: list<string>|null,
     *   force3DS?: bool|null,
     *   metadata?: array<string,MetadataItemShape>,
     *   paymentLink?: bool|null,
     *   paymentMethodID?: string|null,
     *   redirectImmediately?: bool,
     *   requirePhoneNumber?: bool,
     *   returnURL?: string|null,
     *   shortLink?: bool|null,
     *   showSavedPaymentMethods?: bool,
     *   taxID?: string|null,
     * }|PaymentCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PaymentNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|PaymentCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = PaymentCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'payments',
            body: (object) $parsed,
            options: $options,
            convert: PaymentNewResponse::class,
        );
    }

    /**
     * @api
     *
     * @param string $paymentID Payment Id
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Payment>
     *
     * @throws APIException
     */
    public function retrieve(
        string $paymentID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['payments/%1$s', $paymentID],
            options: $requestOptions,
            convert: Payment::class,
        );
    }

    /**
     * @api
     *
     * @param array{
     *   billingCountry?: list<BillingCountry|value-of<BillingCountry>>,
     *   brandID?: string,
     *   cardNetwork?: list<string>,
     *   createdAtGte?: \DateTimeInterface,
     *   createdAtLte?: \DateTimeInterface,
     *   currency?: value-of<Currency>,
     *   customerID?: string,
     *   hasDispute?: bool,
     *   hasRefund?: bool,
     *   pageNumber?: int,
     *   pageSize?: int,
     *   paymentMethodType?: list<string>,
     *   productID?: string,
     *   q?: string,
     *   sortBy?: SortBy|value-of<SortBy>,
     *   sortOrder?: SortOrder|value-of<SortOrder>,
     *   status?: value-of<Status>,
     *   statuses?: list<IntentStatus|value-of<IntentStatus>>,
     *   subscriptionID?: string,
     *   totalAmountGte?: int,
     *   totalAmountLte?: int,
     *   upsell?: bool,
     *   upsellJourneyID?: string,
     * }|PaymentListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultPageNumberPagination<PaymentListResponse>>
     *
     * @throws APIException
     */
    public function list(
        array|PaymentListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = PaymentListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'payments',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'billingCountry' => 'billing_country',
                    'brandID' => 'brand_id',
                    'cardNetwork' => 'card_network',
                    'createdAtGte' => 'created_at_gte',
                    'createdAtLte' => 'created_at_lte',
                    'customerID' => 'customer_id',
                    'hasDispute' => 'has_dispute',
                    'hasRefund' => 'has_refund',
                    'pageNumber' => 'page_number',
                    'pageSize' => 'page_size',
                    'paymentMethodType' => 'payment_method_type',
                    'productID' => 'product_id',
                    'sortBy' => 'sort_by',
                    'sortOrder' => 'sort_order',
                    'subscriptionID' => 'subscription_id',
                    'totalAmountGte' => 'total_amount_gte',
                    'totalAmountLte' => 'total_amount_lte',
                    'upsellJourneyID' => 'upsell_journey_id',
                ],
            ),
            options: $options,
            convert: PaymentListResponse::class,
            page: DefaultPageNumberPagination::class,
        );
    }

    /**
     * @api
     *
     * @param string $paymentID Id of the open payment
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Payment>
     *
     * @throws APIException
     */
    public function cancel(
        string $paymentID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['payments/%1$s/cancel', $paymentID],
            options: $requestOptions,
            convert: Payment::class,
        );
    }

    /**
     * @api
     *
     * @param string $paymentID Payment Id
     * @param array{
     *   currency?: value-of<\Dodopayments\Misc\Currency>
     * }|PaymentRetrieveLineItemsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PaymentGetLineItemsResponse>
     *
     * @throws APIException
     */
    public function retrieveLineItems(
        string $paymentID,
        array|PaymentRetrieveLineItemsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = PaymentRetrieveLineItemsParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['payments/%1$s/line-items', $paymentID],
            query: $parsed,
            options: $options,
            convert: PaymentGetLineItemsResponse::class,
        );
    }

    /**
     * @api
     *
     * @param string $paymentID Id of the failed payment
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManualRetryState>
     *
     * @throws APIException
     */
    public function retrieveRetryState(
        string $paymentID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['payments/%1$s/retry', $paymentID],
            options: $requestOptions,
            convert: ManualRetryState::class,
        );
    }

    /**
     * @api
     *
     * @param string $paymentID Id of the failed payment
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManualRetry>
     *
     * @throws APIException
     */
    public function retry(
        string $paymentID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['payments/%1$s/retry', $paymentID],
            options: $requestOptions,
            convert: ManualRetry::class,
        );
    }
}
