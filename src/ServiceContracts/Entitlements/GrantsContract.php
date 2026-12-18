<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts\Entitlements;

use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Entitlements\Grants\EntitlementGrant;
use Dodopayments\Entitlements\Grants\GrantListParams\Status;
use Dodopayments\Entitlements\Grants\GrantUpdateParams\LicenseKey;
use Dodopayments\RequestOptions;

/**
 * @phpstan-import-type LicenseKeyShape from \Dodopayments\Entitlements\Grants\GrantUpdateParams\LicenseKey
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
interface GrantsContract
{
    /**
     * @api
     *
     * @param string $id Entitlement ID
     * @param string $customerID the customer that gets the entitlement
     * @param string|null $subscriptionID A subscription of the customer whose current product has the entitlement. The grant then
     * follows the subscription: Dodo revokes it on hold and restores it on resume. Omit it for a
     * grant that stays until you revoke it.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $id,
        string $customerID,
        ?string $subscriptionID = null,
        RequestOptions|array|null $requestOptions = null,
    ): EntitlementGrant;

    /**
     * @api
     *
     * @param string $grantID Path param: Grant ID
     * @param string $id Path param: Entitlement ID
     * @param LicenseKey|LicenseKeyShape|null $licenseKey body param: The fields of the license key of the grant
     * @param string|null $subscriptionID Body param: Links the grant and its license key to a subscription of the same customer. The
     * subscription then turns the key off and on, and Dodo makes no second key for it. You
     * cannot send `null`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $grantID,
        string $id,
        LicenseKey|array|null $licenseKey = null,
        ?string $subscriptionID = null,
        RequestOptions|array|null $requestOptions = null,
    ): EntitlementGrant;

    /**
     * @api
     *
     * @param string $id Entitlement ID
     * @param string $customerID Filter by customer ID
     * @param string $externalLicenseID Filter by the ID of the license key on the platform that you used before Dodo
     * @param int $pageNumber Page number (default 0)
     * @param int $pageSize Page size (default 10, max 100)
     * @param Status|value-of<Status> $status Filter by grant status
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultPageNumberPagination<EntitlementGrant>
     *
     * @throws APIException
     */
    public function list(
        string $id,
        ?string $customerID = null,
        ?string $externalLicenseID = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        Status|string|null $status = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultPageNumberPagination;

    /**
     * @api
     *
     * @param string $grantID Grant ID
     * @param string $key the license key value to deliver to the customer
     * @param int|null $activationsLimit Per-key activation limit. Defaults to the entitlement's license-key configuration.
     * @param \DateTimeInterface|null $expiresAt When the key expires. Defaults to the duration in the entitlement's license-key configuration.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function fulfillLicenseKey(
        string $grantID,
        string $key,
        ?int $activationsLimit = null,
        ?\DateTimeInterface $expiresAt = null,
        RequestOptions|array|null $requestOptions = null,
    ): EntitlementGrant;

    /**
     * @api
     *
     * @param string $externalLicenseID Filter by the ID of the license key on the platform that you used before Dodo. The ID is
     * unique in your business, thus the list has zero or one grant.
     * @param int $pageNumber Page number (default 0)
     * @param int $pageSize Page size (default 10, max 100)
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultPageNumberPagination<EntitlementGrant>
     *
     * @throws APIException
     */
    public function listAll(
        ?string $externalLicenseID = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultPageNumberPagination;

    /**
     * @api
     *
     * @param string $grantID Grant ID
     * @param string $id Entitlement ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function revoke(
        string $grantID,
        string $id,
        RequestOptions|array|null $requestOptions = null,
    ): EntitlementGrant;
}
