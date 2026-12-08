<?php

declare(strict_types=1);

namespace Dodopayments\Services\Payouts;

use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Payouts\Breakup\BreakupGetResponseItem;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\Payouts\BreakupContract;
use Dodopayments\Services\Payouts\Breakup\DetailsService;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class BreakupService implements BreakupContract
{
    /**
     * @api
     */
    public BreakupRawService $raw;

    /**
     * @api
     */
    public DetailsService $details;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new BreakupRawService($client);
        $this->details = new DetailsService($client);
    }

    /**
     * @api
     *
     * Returns the breakdown of a payout by event type (payments, refunds, disputes, fees, etc.) in the payout's currency. Each amount is proportionally allocated based on USD equivalent values, ensuring the total sums exactly to the payout amount. A settlement batch payout shows a row in the payout currency at its native amount, and a row in a different currency at the mid-market rate of the payout's conversion. The `currency_conversion` line holds only the conversion fee. The `carried_over` line holds the opening balance from the switch to settlement batches and the older rows that the last earlier payout already covered. The `unattributed` line shows the payout amount that the rows do not account for.
     *
     * @param string $payoutID Id of the Payout to get breakup for
     * @param RequestOpts|null $requestOptions
     *
     * @return list<BreakupGetResponseItem>
     *
     * @throws APIException
     */
    public function retrieve(
        string $payoutID,
        RequestOptions|array|null $requestOptions = null
    ): array {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($payoutID, requestOptions: $requestOptions);

        return $response->parse();
    }
}
