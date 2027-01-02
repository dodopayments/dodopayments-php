<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts\Discounts;

use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Discounts\Customers\CustomerAttachResponse;
use Dodopayments\Discounts\Customers\DiscountCustomer;
use Dodopayments\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
interface CustomersContract
{
    /**
     * @api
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
    ): DefaultPageNumberPagination;

    /**
     * @api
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
    ): CustomerAttachResponse;

    /**
     * @api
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
    ): mixed;
}
