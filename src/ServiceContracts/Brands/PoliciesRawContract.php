<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts\Brands;

use Dodopayments\Brands\Policies\BrandPolicies;
use Dodopayments\Brands\Policies\PolicyUpdateParams;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
interface PoliciesRawContract
{
    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id Brand Id. The business id is the primary brand.
     * @param array<string,mixed>|PolicyUpdateParams $params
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
    ): BaseResponse;
}
