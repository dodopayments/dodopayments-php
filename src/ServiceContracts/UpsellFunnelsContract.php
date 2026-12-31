<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts;

use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\RequestOptions;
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
interface UpsellFunnelsContract
{
    /**
     * @api
     *
     * @param string $name The name that the merchant sees. Customers do not see it.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        RequestOptions|array|null $requestOptions = null
    ): UpsellFunnel;

    /**
     * @api
     *
     * @param string $id The upsell funnel ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): UpsellFunnel;

    /**
     * @api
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
    ): UpsellFunnel;

    /**
     * @api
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
    ): DefaultPageNumberPagination;

    /**
     * @api
     *
     * @param string $id The upsell funnel ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function archive(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): UpsellFunnel;

    /**
     * @api
     *
     * @param string $id The upsell funnel ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function publish(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): UpsellFunnel;

    /**
     * @api
     *
     * @param string $id The upsell funnel ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function restore(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): UpsellFunnel;

    /**
     * @api
     *
     * @param string $upgradeFrom The trigger product of an upgrade offer. The response then has `upgrade_products`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveProductOptions(
        ?string $upgradeFrom = null,
        RequestOptions|array|null $requestOptions = null,
    ): UpsellProductOptions;

    /**
     * @api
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
    ): UpsellReport;

    /**
     * @api
     *
     * @param string $id The upsell funnel ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function unpublish(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): UpsellFunnel;

    /**
     * @api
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
    ): UpsellFunnel;
}
