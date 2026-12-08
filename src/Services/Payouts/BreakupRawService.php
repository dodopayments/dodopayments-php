<?php

declare(strict_types=1);

namespace Dodopayments\Services\Payouts;

use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Conversion\ListOf;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Payouts\Breakup\BreakupGetResponseItem;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\Payouts\BreakupRawContract;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class BreakupRawService implements BreakupRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Returns the breakdown of a payout by event type (payments, refunds, disputes, fees, etc.) in the payout's currency. Each amount is proportionally allocated based on USD equivalent values, ensuring the total sums exactly to the payout amount. A settlement batch payout shows a row in the payout currency at its native amount, and a row in a different currency at the mid-market rate of the payout's conversion. The `currency_conversion` line holds only the conversion fee. The `carried_over` line holds the opening balance from the switch to settlement batches and the older rows that the last earlier payout already covered. The `unattributed` line shows the payout amount that the rows do not account for.
     *
     * @param string $payoutID Id of the Payout to get breakup for
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<list<BreakupGetResponseItem>>
     *
     * @throws APIException
     */
    public function retrieve(
        string $payoutID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['payouts/%1$s/breakup', $payoutID],
            options: $requestOptions,
            convert: new ListOf(BreakupGetResponseItem::class),
        );
    }
}
