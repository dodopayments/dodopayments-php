<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\UpsellJourneysRawContract;
use Dodopayments\UpsellJourneys\UpsellJourney;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class UpsellJourneysRawService implements UpsellJourneysRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Gives the offers that a customer got after a first payment, with the payments of each offer.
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
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['upsell-journeys/%1$s', $id],
            options: $requestOptions,
            convert: UpsellJourney::class,
        );
    }
}
