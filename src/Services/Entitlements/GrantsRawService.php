<?php

declare(strict_types=1);

namespace Dodopayments\Services\Entitlements;

use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Entitlements\Grants\EntitlementGrant;
use Dodopayments\Entitlements\Grants\GrantCreateParams;
use Dodopayments\Entitlements\Grants\GrantFulfillLicenseKeyParams;
use Dodopayments\Entitlements\Grants\GrantListAllParams;
use Dodopayments\Entitlements\Grants\GrantListParams;
use Dodopayments\Entitlements\Grants\GrantListParams\Status;
use Dodopayments\Entitlements\Grants\GrantRevokeParams;
use Dodopayments\Entitlements\Grants\GrantUpdateParams;
use Dodopayments\Entitlements\Grants\GrantUpdateParams\LicenseKey;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\Entitlements\GrantsRawContract;

/**
 * @phpstan-import-type LicenseKeyShape from \Dodopayments\Entitlements\Grants\GrantUpdateParams\LicenseKey
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class GrantsRawService implements GrantsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * POST /entitlements/{id}/grants (public API). Gives a digital files or feature flag
     * entitlement to a customer with no payment, for example to a customer that you imported.
     *
     * @param string $id Entitlement ID
     * @param array{
     *   customerID: string, subscriptionID?: string|null
     * }|GrantCreateParams $params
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
    ): BaseResponse {
        [$parsed, $options] = GrantCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['entitlements/%1$s/grants', $id],
            body: (object) $parsed,
            options: $options,
            convert: EntitlementGrant::class,
        );
    }

    /**
     * @api
     *
     * PATCH /entitlements/{id}/grants/{grant_id} (public API). Only a license key grant that has a
     * key accepts it.
     *
     * @param string $grantID Path param: Grant ID
     * @param array{
     *   id: string,
     *   licenseKey?: LicenseKey|LicenseKeyShape|null,
     *   subscriptionID?: string|null,
     * }|GrantUpdateParams $params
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
    ): BaseResponse {
        [$parsed, $options] = GrantUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['entitlements/%1$s/grants/%2$s', $id, $grantID],
            body: (object) array_diff_key($parsed, array_flip(['id'])),
            options: $options,
            convert: EntitlementGrant::class,
        );
    }

    /**
     * @api
     *
     * GET /entitlements/{id}/grants (public API)
     *
     * @param string $id Entitlement ID
     * @param array{
     *   customerID?: string,
     *   externalLicenseID?: string,
     *   pageNumber?: int,
     *   pageSize?: int,
     *   status?: Status|value-of<Status>,
     * }|GrantListParams $params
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
    ): BaseResponse {
        [$parsed, $options] = GrantListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['entitlements/%1$s/grants', $id],
            query: Util::array_transform_keys(
                $parsed,
                [
                    'customerID' => 'customer_id',
                    'externalLicenseID' => 'external_license_id',
                    'pageNumber' => 'page_number',
                    'pageSize' => 'page_size',
                ],
            ),
            options: $options,
            convert: EntitlementGrant::class,
            page: DefaultPageNumberPagination::class,
        );
    }

    /**
     * @api
     *
     * For entitlements whose license-key config uses `manual` fulfillment, grants
     * are created in the `pending` state without a key. Call this endpoint to
     * deliver the key: the grant moves to `delivered`, the customer is emailed the
     * key, and the `license_key.created` and `entitlement_grant.delivered` webhook
     * events are sent.
     *
     * @param string $grantID Grant ID
     * @param array{
     *   key: string, activationsLimit?: int|null, expiresAt?: \DateTimeInterface|null
     * }|GrantFulfillLicenseKeyParams $params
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
    ): BaseResponse {
        [$parsed, $options] = GrantFulfillLicenseKeyParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['grants/%1$s/license-key', $grantID],
            body: (object) $parsed,
            options: $options,
            convert: EntitlementGrant::class,
        );
    }

    /**
     * @api
     *
     * GET /entitlements/grants (public API)
     *
     * @param array{
     *   externalLicenseID?: string, pageNumber?: int, pageSize?: int
     * }|GrantListAllParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultPageNumberPagination<EntitlementGrant>>
     *
     * @throws APIException
     */
    public function listAll(
        array|GrantListAllParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = GrantListAllParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'entitlements/grants',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'externalLicenseID' => 'external_license_id',
                    'pageNumber' => 'page_number',
                    'pageSize' => 'page_size',
                ],
            ),
            options: $options,
            convert: EntitlementGrant::class,
            page: DefaultPageNumberPagination::class,
        );
    }

    /**
     * @api
     *
     * Revoke a single grant. Idempotent: re-revoking an already-revoked
     * grant returns the grant in its current state.
     *
     * @param string $grantID Grant ID
     * @param array{id: string}|GrantRevokeParams $params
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
    ): BaseResponse {
        [$parsed, $options] = GrantRevokeParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['entitlements/%1$s/grants/%2$s', $id, $grantID],
            options: $options,
            convert: EntitlementGrant::class,
        );
    }
}
