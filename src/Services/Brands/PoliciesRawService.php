<?php

declare(strict_types=1);

namespace Dodopayments\Services\Brands;

use Dodopayments\Brands\Policies\BrandPolicies;
use Dodopayments\Brands\Policies\PolicyUpdateParams;
use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\Brands\PoliciesRawContract;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class PoliciesRawService implements PoliciesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Get the current policy links of a brand.
     *
     * @param string $id Brand Id. The business id is the primary brand.
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BrandPolicies>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['brands/%1$s/policies', $id],
            options: $requestOptions,
            convert: BrandPolicies::class,
        );
    }

    /**
     * @api
     *
     * Add a version of the policy links of a brand. The checkout shows these links when the
     * session has `require_terms_acceptance`. A request equal to the current links adds no version.
     *
     * @param string $id Brand Id. The business id is the primary brand.
     * @param array{
     *   termsOfService: string,
     *   privacyPolicy?: string|null,
     *   refundPolicy?: string|null,
     * }|PolicyUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BrandPolicies>
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|PolicyUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = PolicyUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['brands/%1$s/policies', $id],
            body: (object) $parsed,
            options: $options,
            convert: BrandPolicies::class,
        );
    }
}
