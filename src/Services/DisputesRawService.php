<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Disputes\DisputeChallengeParams;
use Dodopayments\Disputes\DisputeListParams;
use Dodopayments\Disputes\DisputeListParams\BillingCountry;
use Dodopayments\Disputes\DisputeListParams\Currency;
use Dodopayments\Disputes\DisputeListParams\DisputeStage;
use Dodopayments\Disputes\DisputeListParams\DisputeStatus;
use Dodopayments\Disputes\DisputeListParams\SortBy;
use Dodopayments\Disputes\DisputeListParams\SortOrder;
use Dodopayments\Disputes\DisputeListResponse;
use Dodopayments\Disputes\Evidences\EvidenceFileInput;
use Dodopayments\Disputes\GetDispute;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\DisputesRawContract;

/**
 * @phpstan-import-type EvidenceFileInputShape from \Dodopayments\Disputes\Evidences\EvidenceFileInput
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class DisputesRawService implements DisputesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * @param string $disputeID Dispute Id
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<GetDispute>
     *
     * @throws APIException
     */
    public function retrieve(
        string $disputeID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['disputes/%1$s', $disputeID],
            options: $requestOptions,
            convert: GetDispute::class,
        );
    }

    /**
     * @api
     *
     * @param array{
     *   amountGte?: int,
     *   amountLte?: int,
     *   billingCountry?: list<BillingCountry|value-of<BillingCountry>>,
     *   createdAtGte?: \DateTimeInterface,
     *   createdAtLte?: \DateTimeInterface,
     *   currency?: value-of<Currency>,
     *   customerID?: string,
     *   disputeStage?: DisputeStage|value-of<DisputeStage>,
     *   disputeStages?: list<\Dodopayments\Disputes\DisputeStage|value-of<\Dodopayments\Disputes\DisputeStage>>,
     *   disputeStatus?: value-of<DisputeStatus>,
     *   disputeStatuses?: list<\Dodopayments\Disputes\DisputeStatus|value-of<\Dodopayments\Disputes\DisputeStatus>>,
     *   pageNumber?: int,
     *   pageSize?: int,
     *   sortBy?: SortBy|value-of<SortBy>,
     *   sortOrder?: SortOrder|value-of<SortOrder>,
     * }|DisputeListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultPageNumberPagination<DisputeListResponse>>
     *
     * @throws APIException
     */
    public function list(
        array|DisputeListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = DisputeListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'disputes',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'amountGte' => 'amount_gte',
                    'amountLte' => 'amount_lte',
                    'billingCountry' => 'billing_country',
                    'createdAtGte' => 'created_at_gte',
                    'createdAtLte' => 'created_at_lte',
                    'customerID' => 'customer_id',
                    'disputeStage' => 'dispute_stage',
                    'disputeStages' => 'dispute_stages',
                    'disputeStatus' => 'dispute_status',
                    'disputeStatuses' => 'dispute_statuses',
                    'pageNumber' => 'page_number',
                    'pageSize' => 'page_size',
                    'sortBy' => 'sort_by',
                    'sortOrder' => 'sort_order',
                ],
            ),
            options: $options,
            convert: DisputeListResponse::class,
            page: DefaultPageNumberPagination::class,
        );
    }

    /**
     * @api
     *
     * Accept an open dispute.
     *
     * @param string $disputeID Dispute ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<GetDispute>
     *
     * @throws APIException
     */
    public function accept(
        string $disputeID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['disputes/%1$s/accept', $disputeID],
            options: $requestOptions,
            convert: GetDispute::class,
        );
    }

    /**
     * @api
     *
     * If the dispute has a draft evidence from the dashboard, the draft becomes the evidence. Each
     * field that you send replaces the draft value. Each field that you do not send keeps the draft
     * value. A `files` list replaces the draft files.
     *
     * @param string $disputeID Dispute ID
     * @param array{
     *   files?: list<EvidenceFileInput|EvidenceFileInputShape>|null,
     *   productServiceDetails?: string|null,
     *   productType?: string|null,
     *   reasonToWin?: string|null,
     *   remarks?: string|null,
     * }|DisputeChallengeParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<GetDispute>
     *
     * @throws APIException
     */
    public function challenge(
        string $disputeID,
        array|DisputeChallengeParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = DisputeChallengeParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['disputes/%1$s/challenge', $disputeID],
            body: (object) $parsed,
            options: $options,
            convert: GetDispute::class,
        );
    }
}
