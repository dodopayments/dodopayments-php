<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Clear;
use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\LicenseKeys\LicenseKey;
use Dodopayments\LicenseKeys\LicenseKeyListParams\Source;
use Dodopayments\LicenseKeys\LicenseKeyListParams\Status;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\LicenseKeysContract;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class LicenseKeysService implements LicenseKeysContract
{
    /**
     * @api
     */
    public LicenseKeysRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new LicenseKeysRawService($client);
    }

    /**
     * @api
     *
     * @param string $customerID the customer this license key belongs to
     * @param string $key the license key string to import
     * @param string $productID the product this license key is for
     * @param int|null $activationsLimit Maximum number of activations allowed. Null means unlimited.
     * @param \DateTimeInterface|null $expiresAt Expiration timestamp. Null means the key never expires.
     * @param string|null $externalLicenseID The ID of the license key on the platform that you used before Dodo. It must be unique
     * in your business. The product must have a license key entitlement.
     * @param string|null $subscriptionID Links the key to a subscription of the same customer. The key then gets the status of the
     * subscription, and Dodo makes no second key for it. You cannot send `expires_at` together
     * with this field.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $customerID,
        string $key,
        string $productID,
        ?int $activationsLimit = null,
        ?\DateTimeInterface $expiresAt = null,
        ?string $externalLicenseID = null,
        ?string $subscriptionID = null,
        RequestOptions|array|null $requestOptions = null,
    ): LicenseKey {
        $params = Util::removeNulls(
            [
                'customerID' => $customerID,
                'key' => $key,
                'productID' => $productID,
                'activationsLimit' => $activationsLimit,
                'expiresAt' => $expiresAt,
                'externalLicenseID' => $externalLicenseID,
                'subscriptionID' => $subscriptionID,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @deprecated
     *
     * @api
     *
     * @param string $id License key ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): LicenseKey {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @deprecated
     *
     * @api
     *
     * @param string $id License key ID
     * @param int|Clear|null $activationsLimit The updated activation limit for the license key.
     * Use `null` to remove the limit, or omit this field to leave it unchanged.
     * @param bool|Clear|null $disabled Indicates whether the license key should be disabled.
     * A value of `true` disables the key, while `false` enables it. Omit this field to leave it unchanged.
     * @param \DateTimeInterface|Clear|null $expiresAt The updated expiration timestamp for the license key in UTC.
     * Use `null` to remove the expiration date, or omit this field to leave it unchanged.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        int|Clear|null $activationsLimit = null,
        bool|Clear|null $disabled = null,
        \DateTimeInterface|Clear|null $expiresAt = null,
        RequestOptions|array|null $requestOptions = null,
    ): LicenseKey {
        $params = Util::removeNulls(
            [
                'activationsLimit' => $activationsLimit,
                'disabled' => $disabled,
                'expiresAt' => $expiresAt,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @deprecated
     *
     * @api
     *
     * @param \DateTimeInterface $createdAtGte Filter license keys created on or after this timestamp
     * @param \DateTimeInterface $createdAtLte Filter license keys created on or before this timestamp
     * @param string $customerID Filter by customer ID
     * @param int $pageNumber Page number default is 0
     * @param int $pageSize Page size default is 10 max is 100
     * @param string $productID Filter by product ID
     * @param Source|value-of<Source> $source Filter by license key source
     * @param Status|value-of<Status> $status Filter by license key status
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultPageNumberPagination<LicenseKey>
     *
     * @throws APIException
     */
    public function list(
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        ?string $customerID = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        ?string $productID = null,
        Source|string|null $source = null,
        Status|string|null $status = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultPageNumberPagination {
        $params = Util::removeNulls(
            [
                'createdAtGte' => $createdAtGte,
                'createdAtLte' => $createdAtLte,
                'customerID' => $customerID,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
                'productID' => $productID,
                'source' => $source,
                'status' => $status,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
