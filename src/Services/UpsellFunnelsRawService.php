<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\UpsellFunnelsRawContract;
use Dodopayments\UpsellFunnels\UpsellDraftOffer;
use Dodopayments\UpsellFunnels\UpsellFunnel;
use Dodopayments\UpsellFunnels\UpsellFunnelCreateParams;
use Dodopayments\UpsellFunnels\UpsellFunnelListItem;
use Dodopayments\UpsellFunnels\UpsellFunnelListParams;
use Dodopayments\UpsellFunnels\UpsellFunnelRetrieveProductOptionsParams;
use Dodopayments\UpsellFunnels\UpsellFunnelRetrieveReportParams;
use Dodopayments\UpsellFunnels\UpsellFunnelStatus;
use Dodopayments\UpsellFunnels\UpsellFunnelTrigger;
use Dodopayments\UpsellFunnels\UpsellFunnelUpdateDraftParams;
use Dodopayments\UpsellFunnels\UpsellFunnelUpdateParams;
use Dodopayments\UpsellFunnels\UpsellProductOptions;
use Dodopayments\UpsellFunnels\UpsellReport;

/**
 * @phpstan-import-type UpsellDraftOfferShape from \Dodopayments\UpsellFunnels\UpsellDraftOffer
 * @phpstan-import-type UpsellFunnelTriggerShape from \Dodopayments\UpsellFunnels\UpsellFunnelTrigger
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class UpsellFunnelsRawService implements UpsellFunnelsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Adds a funnel with the status `draft` and an empty draft.
     *
     * @param array{name: string}|UpsellFunnelCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UpsellFunnel>
     *
     * @throws APIException
     */
    public function create(
        array|UpsellFunnelCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = UpsellFunnelCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'upsell-funnels',
            body: (object) $parsed,
            options: $options,
            convert: UpsellFunnel::class,
        );
    }

    /**
     * @api
     *
     * Gives one funnel with its live version and its draft.
     *
     * @param string $id The upsell funnel ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UpsellFunnel>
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
            path: ['upsell-funnels/%1$s', $id],
            options: $requestOptions,
            convert: UpsellFunnel::class,
        );
    }

    /**
     * @api
     *
     * Changes the name of the funnel. The versions do not change.
     *
     * @param string $id The upsell funnel ID
     * @param array{name: string}|UpsellFunnelUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UpsellFunnel>
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|UpsellFunnelUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = UpsellFunnelUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['upsell-funnels/%1$s', $id],
            body: (object) $parsed,
            options: $options,
            convert: UpsellFunnel::class,
        );
    }

    /**
     * @api
     *
     * Lists the funnels of the business, the newest first.
     *
     * @param array{
     *   pageNumber?: int,
     *   pageSize?: int,
     *   status?: UpsellFunnelStatus|value-of<UpsellFunnelStatus>,
     * }|UpsellFunnelListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultPageNumberPagination<UpsellFunnelListItem>>
     *
     * @throws APIException
     */
    public function list(
        array|UpsellFunnelListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = UpsellFunnelListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'upsell-funnels',
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page_number', 'pageSize' => 'page_size']
            ),
            options: $options,
            convert: UpsellFunnelListItem::class,
            page: DefaultPageNumberPagination::class,
        );
    }

    /**
     * @api
     *
     * Archives the funnel. A live funnel stops its offers. The funnel keeps its offers for a restore.
     *
     * @param string $id The upsell funnel ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UpsellFunnel>
     *
     * @throws APIException
     */
    public function archive(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['upsell-funnels/%1$s/archive', $id],
            options: $requestOptions,
            convert: UpsellFunnel::class,
        );
    }

    /**
     * @api
     *
     * Makes the draft the live version of the funnel.
     *
     * @param string $id The upsell funnel ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UpsellFunnel>
     *
     * @throws APIException
     */
    public function publish(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['upsell-funnels/%1$s/publish', $id],
            options: $requestOptions,
            convert: UpsellFunnel::class,
        );
    }

    /**
     * @api
     *
     * Puts an archived funnel back to `draft`.
     *
     * @param string $id The upsell funnel ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UpsellFunnel>
     *
     * @throws APIException
     */
    public function restore(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['upsell-funnels/%1$s/restore', $id],
            options: $requestOptions,
            convert: UpsellFunnel::class,
        );
    }

    /**
     * @api
     *
     * Gives the products and the collections that live funnels hold, and the products that can be an
     * upgrade of `upgrade_from`. A publish can still refuse a product.
     *
     * @param array{
     *   upgradeFrom?: string
     * }|UpsellFunnelRetrieveProductOptionsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UpsellProductOptions>
     *
     * @throws APIException
     */
    public function retrieveProductOptions(
        array|UpsellFunnelRetrieveProductOptionsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = UpsellFunnelRetrieveProductOptionsParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'upsell-funnels/product-options',
            query: Util::array_transform_keys(
                $parsed,
                ['upgradeFrom' => 'upgrade_from']
            ),
            options: $options,
            convert: UpsellProductOptions::class,
        );
    }

    /**
     * @api
     *
     * Gives the result of each offer of one version, and the paths of the customers. The counts can be
     * some minutes late.
     *
     * @param string $id The upsell funnel ID
     * @param array{
     *   from?: \DateTimeInterface, to?: \DateTimeInterface, version?: int
     * }|UpsellFunnelRetrieveReportParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UpsellReport>
     *
     * @throws APIException
     */
    public function retrieveReport(
        string $id,
        array|UpsellFunnelRetrieveReportParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = UpsellFunnelRetrieveReportParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['upsell-funnels/%1$s/report', $id],
            query: $parsed,
            options: $options,
            convert: UpsellReport::class,
        );
    }

    /**
     * @api
     *
     * Stops the offers of a live funnel. The funnel goes back to `draft` and keeps its offers.
     *
     * @param string $id The upsell funnel ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UpsellFunnel>
     *
     * @throws APIException
     */
    public function unpublish(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['upsell-funnels/%1$s/unpublish', $id],
            options: $requestOptions,
            convert: UpsellFunnel::class,
        );
    }

    /**
     * @api
     *
     * Replaces the draft of the funnel. The live version does not change until the next publish. The
     * response has new offer IDs, which the next request can use as offer keys.
     *
     * @param string $id The upsell funnel ID
     * @param array{
     *   offers: list<UpsellDraftOffer|UpsellDraftOfferShape>,
     *   triggers: list<UpsellFunnelTrigger|UpsellFunnelTriggerShape>,
     *   firstOffer?: string|null,
     * }|UpsellFunnelUpdateDraftParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UpsellFunnel>
     *
     * @throws APIException
     */
    public function updateDraft(
        string $id,
        array|UpsellFunnelUpdateDraftParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = UpsellFunnelUpdateDraftParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['upsell-funnels/%1$s/draft', $id],
            body: (object) $parsed,
            options: $options,
            convert: UpsellFunnel::class,
        );
    }
}
