<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\UpsellJourneysContract;
use Dodopayments\UpsellJourneys\UpsellJourney;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class UpsellJourneysService implements UpsellJourneysContract
{
    /**
     * @api
     */
    public UpsellJourneysRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new UpsellJourneysRawService($client);
    }

    /**
     * @api
     *
     * Gives the offers that a customer got after a first payment, with the payments of each offer.
     *
     * @param string $id The upsell journey ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): UpsellJourney {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }
}
