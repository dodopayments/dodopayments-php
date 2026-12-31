<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts;

use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\RequestOptions;
use Dodopayments\UpsellJourneys\UpsellJourney;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
interface UpsellJourneysRawContract
{
    /**
     * @api
     *
     * @param string $id The upsell journey ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UpsellJourney>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;
}
