<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts;

use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\RequestOptions;
use Dodopayments\UpsellFunnels\UpsellFunnel;
use Dodopayments\UpsellFunnels\UpsellFunnelCreateParams;
use Dodopayments\UpsellFunnels\UpsellFunnelListItem;
use Dodopayments\UpsellFunnels\UpsellFunnelListParams;
use Dodopayments\UpsellFunnels\UpsellFunnelRetrieveProductOptionsParams;
use Dodopayments\UpsellFunnels\UpsellFunnelRetrieveReportParams;
use Dodopayments\UpsellFunnels\UpsellFunnelUpdateDraftParams;
use Dodopayments\UpsellFunnels\UpsellFunnelUpdateParams;
use Dodopayments\UpsellFunnels\UpsellProductOptions;
use Dodopayments\UpsellFunnels\UpsellReport;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
interface UpsellFunnelsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|UpsellFunnelCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UpsellFunnel>
     *
     * @throws APIException
     */
    public function create(
        array|UpsellFunnelCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id The upsell funnel ID
     * @param array<string,mixed>|UpsellFunnelUpdateParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|UpsellFunnelListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultPageNumberPagination<UpsellFunnelListItem>>
     *
     * @throws APIException
     */
    public function list(
        array|UpsellFunnelListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|UpsellFunnelRetrieveProductOptionsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UpsellProductOptions>
     *
     * @throws APIException
     */
    public function retrieveProductOptions(
        array|UpsellFunnelRetrieveProductOptionsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id The upsell funnel ID
     * @param array<string,mixed>|UpsellFunnelRetrieveReportParams $params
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
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $id The upsell funnel ID
     * @param array<string,mixed>|UpsellFunnelUpdateDraftParams $params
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
    ): BaseResponse;
}
