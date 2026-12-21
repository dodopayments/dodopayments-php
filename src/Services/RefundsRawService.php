<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Misc\Currency;
use Dodopayments\Payments\RefundListItem;
use Dodopayments\Refunds\Refund;
use Dodopayments\Refunds\RefundCreateParams;
use Dodopayments\Refunds\RefundCreateParams\Item;
use Dodopayments\Refunds\RefundListParams;
use Dodopayments\Refunds\RefundListParams\BillingCountry;
use Dodopayments\Refunds\RefundListParams\SortBy;
use Dodopayments\Refunds\RefundListParams\SortOrder;
use Dodopayments\Refunds\RefundListParams\Status;
use Dodopayments\Refunds\RefundListParams\Status1;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\RefundsRawContract;

/**
 * @phpstan-import-type ItemShape from \Dodopayments\Refunds\RefundCreateParams\Item
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class RefundsRawService implements RefundsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * @param array{
     *   paymentID: string,
     *   currency?: value-of<Currency>,
     *   items?: list<Item|ItemShape>|null,
     *   metadata?: array<string,MetadataItemShape>,
     *   reason?: string|null,
     * }|RefundCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Refund>
     *
     * @throws APIException
     */
    public function create(
        array|RefundCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = RefundCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'refunds',
            body: (object) $parsed,
            options: $options,
            convert: Refund::class,
        );
    }

    /**
     * @api
     *
     * @param string $refundID Refund Id
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Refund>
     *
     * @throws APIException
     */
    public function retrieve(
        string $refundID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['refunds/%1$s', $refundID],
            options: $requestOptions,
            convert: Refund::class,
        );
    }

    /**
     * @api
     *
     * @param array{
     *   amountGte?: int,
     *   amountLte?: int,
     *   billingCountry?: list<BillingCountry|value-of<BillingCountry>>,
     *   createdAtGte?: \DateTimeInterface,
     *   createdAtLte?: \DateTimeInterface,
     *   currency?: value-of<RefundListParams\Currency>,
     *   customerID?: string,
     *   pageNumber?: int,
     *   pageSize?: int,
     *   q?: string,
     *   sortBy?: SortBy|value-of<SortBy>,
     *   sortOrder?: SortOrder|value-of<SortOrder>,
     *   status?: Status|value-of<Status>,
     *   statuses?: list<Status1|value-of<Status1>>,
     *   subscriptionID?: string,
     * }|RefundListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultPageNumberPagination<RefundListItem>>
     *
     * @throws APIException
     */
    public function list(
        array|RefundListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = RefundListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'refunds',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'amountGte' => 'amount_gte',
                    'amountLte' => 'amount_lte',
                    'billingCountry' => 'billing_country',
                    'createdAtGte' => 'created_at_gte',
                    'createdAtLte' => 'created_at_lte',
                    'customerID' => 'customer_id',
                    'pageNumber' => 'page_number',
                    'pageSize' => 'page_size',
                    'sortBy' => 'sort_by',
                    'sortOrder' => 'sort_order',
                    'subscriptionID' => 'subscription_id',
                ],
            ),
            options: $options,
            convert: RefundListItem::class,
            page: DefaultPageNumberPagination::class,
        );
    }
}
