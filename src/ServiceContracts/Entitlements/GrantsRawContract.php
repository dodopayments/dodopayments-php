<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts\Entitlements;

use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Entitlements\Grants\EntitlementGrant;
use Dodopayments\Entitlements\Grants\GrantCreateParams;
use Dodopayments\Entitlements\Grants\GrantFulfillLicenseKeyParams;
use Dodopayments\Entitlements\Grants\GrantListAllParams;
use Dodopayments\Entitlements\Grants\GrantListParams;
use Dodopayments\Entitlements\Grants\GrantRevokeParams;
use Dodopayments\Entitlements\Grants\GrantUpdateParams;
use Dodopayments\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
interface GrantsRawContract
{
    /**
     * @api
     *
     * @param string $id Entitlement ID
     * @param array<string,mixed>|GrantCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<EntitlementGrant>
     *
     * @throws APIException
     */
    public function create(
        string $id,
        array|GrantCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $grantID Path param: Grant ID
     * @param array<string,mixed>|GrantUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<EntitlementGrant>
     *
     * @throws APIException
     */
    public function update(
        string $grantID,
        array|GrantUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id Entitlement ID
     * @param array<string,mixed>|GrantListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultPageNumberPagination<EntitlementGrant>>
     *
     * @throws APIException
     */
    public function list(
        string $id,
        array|GrantListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $grantID Grant ID
     * @param array<string,mixed>|GrantFulfillLicenseKeyParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<EntitlementGrant>
     *
     * @throws APIException
     */
    public function fulfillLicenseKey(
        string $grantID,
        array|GrantFulfillLicenseKeyParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|GrantListAllParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultPageNumberPagination<EntitlementGrant>>
     *
     * @throws APIException
     */
    public function listAll(
        array|GrantListAllParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $grantID Grant ID
     * @param array<string,mixed>|GrantRevokeParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<EntitlementGrant>
     *
     * @throws APIException
     */
    public function revoke(
        string $grantID,
        array|GrantRevokeParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
