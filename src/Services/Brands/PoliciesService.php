<?php

declare(strict_types=1);

namespace Dodopayments\Services\Brands;

use Dodopayments\Brands\Policies\BrandPolicies;
use Dodopayments\Clear;
use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\Brands\PoliciesContract;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class PoliciesService implements PoliciesContract
{
    /**
     * @api
     */
    public PoliciesRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new PoliciesRawService($client);
    }

    /**
     * @api
     *
     * Get the current policy links of a brand.
     *
     * @param string $id Brand Id. The business id is the primary brand.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BrandPolicies {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Add a version of the policy links of a brand. The checkout shows these links when the
     * session has `require_terms_acceptance`. A request equal to the current links adds no version.
     *
     * @param string $id Brand Id. The business id is the primary brand.
     * @param string $termsOfService URL of the Terms of Service page. Only http and https URLs are valid.
     * @param string|Clear|null $privacyPolicy URL of the Privacy Policy page. Only http and https URLs are valid. An empty value is no
     * link.
     * @param string|Clear|null $refundPolicy URL of the Refund Policy page. Only http and https URLs are valid. An empty value is no
     * link.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        string $termsOfService,
        string|Clear|null $privacyPolicy = null,
        string|Clear|null $refundPolicy = null,
        RequestOptions|array|null $requestOptions = null,
    ): BrandPolicies {
        $params = Util::removeNulls(
            [
                'termsOfService' => $termsOfService,
                'privacyPolicy' => $privacyPolicy,
                'refundPolicy' => $refundPolicy,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
