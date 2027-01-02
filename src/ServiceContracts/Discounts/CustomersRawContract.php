<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts\Discounts;

use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Discounts\Customers\CustomerAttachParams;
use Dodopayments\Discounts\Customers\CustomerAttachResponse;
use Dodopayments\Discounts\Customers\CustomerDetachParams;
use Dodopayments\Discounts\Customers\CustomerListParams;
use Dodopayments\Discounts\Customers\DiscountCustomer;
use Dodopayments\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
interface CustomersRawContract
{
    /**
     * @api
     *
     * @param string $discountID Discount Id
     * @param array<string,mixed>|CustomerListParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $discountID Discount Id
     * @param array<string,mixed>|CustomerAttachParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $customerID Customer Id
     * @param array<string,mixed>|CustomerDetachParams $params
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
    ): BaseResponse;
}
