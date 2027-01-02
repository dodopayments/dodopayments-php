<?php

declare(strict_types=1);

namespace Dodopayments\Services\Discounts;

use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Discounts\Customers\CustomerAttachResponse;
use Dodopayments\Discounts\Customers\DiscountCustomer;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\Discounts\CustomersContract;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class CustomersService implements CustomersContract
{
    /**
     * @api
     */
    public CustomersRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new CustomersRawService($client);
    }

    /**
     * @api
     *
     * GET /discounts/{discount_id}/customers
     *
     * @param string $discountID Discount Id
     * @param int $pageNumber page number (default = 0)
     * @param int $pageSize page size (default = 10, max = 100)
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultPageNumberPagination<DiscountCustomer>
     *
     * @throws APIException
     */
    public function list(
        string $discountID,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultPageNumberPagination {
        $params = Util::removeNulls(
            ['pageNumber' => $pageNumber, 'pageSize' => $pageSize]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($discountID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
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
     * @param list<string> $customerIDs Customer IDs to attach (1..=1000). All must exist in the caller's business.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function attach(
        string $discountID,
        array $customerIDs,
        RequestOptions|array|null $requestOptions = null,
    ): CustomerAttachResponse {
        $params = Util::removeNulls(['customerIDs' => $customerIDs]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->attach($discountID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * DELETE /discounts/{discount_id}/customers/{customer_id}
     *
     * @param string $customerID Customer Id
     * @param string $discountID Discount Id
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function detach(
        string $customerID,
        string $discountID,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['discountID' => $discountID]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->detach($customerID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
