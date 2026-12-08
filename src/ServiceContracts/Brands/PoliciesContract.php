<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts\Brands;

use Dodopayments\Brands\Policies\BrandPolicies;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
interface PoliciesContract
{
    /**
     * @api
     *
     * @param string $id Brand Id. The business id is the primary brand.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BrandPolicies;

    /**
     * @api
     *
     * @param string $id Brand Id. The business id is the primary brand.
     * @param string $termsOfService URL of the Terms of Service page. Only http and https URLs are valid.
     * @param string|null $privacyPolicy URL of the Privacy Policy page. Only http and https URLs are valid. An empty value is no
     * link.
     * @param string|null $refundPolicy URL of the Refund Policy page. Only http and https URLs are valid. An empty value is no
     * link.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        string $termsOfService,
        ?string $privacyPolicy = null,
        ?string $refundPolicy = null,
        RequestOptions|array|null $requestOptions = null,
    ): BrandPolicies;
}
