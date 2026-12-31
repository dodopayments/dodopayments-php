<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\UpsellFunnelsContract;
use Dodopayments\UpsellFunnels\UpsellDraftOffer;
use Dodopayments\UpsellFunnels\UpsellFunnel;
use Dodopayments\UpsellFunnels\UpsellFunnelListItem;
use Dodopayments\UpsellFunnels\UpsellFunnelStatus;
use Dodopayments\UpsellFunnels\UpsellFunnelTrigger;
use Dodopayments\UpsellFunnels\UpsellProductOptions;
use Dodopayments\UpsellFunnels\UpsellReport;

/**
 * @phpstan-import-type UpsellDraftOfferShape from \Dodopayments\UpsellFunnels\UpsellDraftOffer
 * @phpstan-import-type UpsellFunnelTriggerShape from \Dodopayments\UpsellFunnels\UpsellFunnelTrigger
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class UpsellFunnelsService implements UpsellFunnelsContract
{
    /**
     * @api
     */
    public UpsellFunnelsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new UpsellFunnelsRawService($client);
    }

    /**
     * @api
     *
     * Adds a funnel with the status `draft` and an empty draft.
     *
     * @param string $name The name that the merchant sees. Customers do not see it.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        RequestOptions|array|null $requestOptions = null
    ): UpsellFunnel {
        $params = Util::removeNulls(['name' => $name]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Gives one funnel with its live version and its draft.
     *
     * @param string $id The upsell funnel ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): UpsellFunnel {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Changes the name of the funnel. The versions do not change.
     *
     * @param string $id The upsell funnel ID
     * @param string $name The name that the merchant sees. Customers do not see it.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        string $name,
        RequestOptions|array|null $requestOptions = null
    ): UpsellFunnel {
        $params = Util::removeNulls(['name' => $name]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists the funnels of the business, the newest first.
     *
     * @param int $pageNumber the default is 0, the first page
     * @param int $pageSize 1 to 100. The default is 10.
     * @param UpsellFunnelStatus|value-of<UpsellFunnelStatus> $status with no status, the list has the funnels of each status
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultPageNumberPagination<UpsellFunnelListItem>
     *
     * @throws APIException
     */
    public function list(
        ?int $pageNumber = null,
        ?int $pageSize = null,
        UpsellFunnelStatus|string|null $status = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultPageNumberPagination {
        $params = Util::removeNulls(
            [
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
                'status' => $status,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Archives the funnel. A live funnel stops its offers. The funnel keeps its offers for a restore.
     *
     * @param string $id The upsell funnel ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function archive(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): UpsellFunnel {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->archive($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Makes the draft the live version of the funnel.
     *
     * @param string $id The upsell funnel ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function publish(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): UpsellFunnel {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->publish($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Puts an archived funnel back to `draft`.
     *
     * @param string $id The upsell funnel ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function restore(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): UpsellFunnel {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->restore($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Gives the products and the collections that live funnels hold, and the products that can be an
     * upgrade of `upgrade_from`. A publish can still refuse a product.
     *
     * @param string $upgradeFrom The trigger product of an upgrade offer. The response then has `upgrade_products`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveProductOptions(
        ?string $upgradeFrom = null,
        RequestOptions|array|null $requestOptions = null
    ): UpsellProductOptions {
        $params = Util::removeNulls(['upgradeFrom' => $upgradeFrom]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveProductOptions(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Gives the result of each offer of one version, and the paths of the customers. The counts can be
     * some minutes late.
     *
     * @param string $id The upsell funnel ID
     * @param \DateTimeInterface $from The report counts the journeys that started at or after this time. The default is 30 days
     * before `to`.
     * @param \DateTimeInterface $to The end of the date range. The default is now, and a later time counts as now. The range can
     * have a maximum of 366 days.
     * @param int $version The number of a published version. The default is the live version.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveReport(
        string $id,
        ?\DateTimeInterface $from = null,
        ?\DateTimeInterface $to = null,
        ?int $version = null,
        RequestOptions|array|null $requestOptions = null,
    ): UpsellReport {
        $params = Util::removeNulls(
            ['from' => $from, 'to' => $to, 'version' => $version]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveReport($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Stops the offers of a live funnel. The funnel goes back to `draft` and keeps its offers.
     *
     * @param string $id The upsell funnel ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function unpublish(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): UpsellFunnel {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->unpublish($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Replaces the draft of the funnel. The live version does not change until the next publish. The
     * response has new offer IDs, which the next request can use as offer keys.
     *
     * @param string $id The upsell funnel ID
     * @param list<UpsellDraftOffer|UpsellDraftOfferShape> $offers
     * @param list<UpsellFunnelTrigger|UpsellFunnelTriggerShape> $triggers one or more products, or exactly one collection
     * @param string|null $firstOffer The key of the first offer. Necessary when the draft has offers.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updateDraft(
        string $id,
        array $offers,
        array $triggers,
        ?string $firstOffer = null,
        RequestOptions|array|null $requestOptions = null,
    ): UpsellFunnel {
        $params = Util::removeNulls(
            [
                'offers' => $offers,
                'triggers' => $triggers,
                'firstOffer' => $firstOffer,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->updateDraft($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
