<?php

declare(strict_types=1);

namespace Dodopayments\Services\Discounts;

use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Discounts\Customers\CustomerAttachParams;
use Dodopayments\Discounts\Customers\CustomerAttachResponse;
use Dodopayments\Discounts\Customers\CustomerDetachParams;
use Dodopayments\Discounts\Customers\CustomerListParams;
use Dodopayments\Discounts\Customers\DiscountCustomer;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\Discounts\CustomersRawContract;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class CustomersRawService implements CustomersRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * GET /discounts/{discount_id}/customers
     *
     * @param string $discountID Discount Id
     * @param array{pageNumber?: int, pageSize?: int}|CustomerListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultPageNumberPagination<DiscountCustomer>>
     *
     * @throws APIException
     */
    public function list(
        string $discountID,
        array|CustomerListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CustomerListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['discounts/%1$s/customers', $discountID],
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page_number', 'pageSize' => 'page_size']
            ),
            options: $options,
            convert: DiscountCustomer::class,
            page: DefaultPageNumberPagination::class,
        );
    }

    /**
     * @api
     *
     * Idempotently attaches customers to a discount's allowlist (backs
     * `customer_eligibility = 'specific'`). All `customer_ids` must already
     * exist in the caller's business; unknown/foreign ids reject the whole
     * request with 422.
     *
     * @param string $discountID Discount Id
     * @param array{customerIDs: list<string>}|CustomerAttachParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CustomerAttachResponse>
     *
     * @throws APIException
     */
    public function attach(
        string $discountID,
        array|CustomerAttachParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CustomerAttachParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['discounts/%1$s/customers', $discountID],
            body: (object) $parsed,
            options: $options,
            convert: CustomerAttachResponse::class,
        );
    }

    /**
     * @api
     *
     * DELETE /discounts/{discount_id}/customers/{customer_id}
     *
     * @param string $customerID Customer Id
     * @param array{discountID: string}|CustomerDetachParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function detach(
        string $customerID,
        array|CustomerDetachParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CustomerDetachParams::parseRequest(
            $params,
            $requestOptions,
        );
        $discountID = $parsed['discountID'];
        unset($parsed['discountID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['discounts/%1$s/customers/%2$s', $discountID, $customerID],
            options: $options,
            convert: null,
        );
    }
}
