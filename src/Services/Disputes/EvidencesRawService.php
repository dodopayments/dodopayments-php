<?php

declare(strict_types=1);

namespace Dodopayments\Services\Disputes;

use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Disputes\Evidences\DisputeEvidence;
use Dodopayments\Disputes\Evidences\EvidenceListParams;
use Dodopayments\Disputes\Evidences\EvidenceRetrieveParams;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\Disputes\EvidencesRawContract;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class EvidencesRawService implements EvidencesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Get one evidence of a dispute.
     *
     * @param string $evidenceID Evidence ID
     * @param array{disputeID: string}|EvidenceRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DisputeEvidence>
     *
     * @throws APIException
     */
    public function retrieve(
        string $evidenceID,
        array|EvidenceRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = EvidenceRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $disputeID = $parsed['disputeID'];
        unset($parsed['disputeID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['disputes/%1$s/evidences/%2$s', $disputeID, $evidenceID],
            options: $options,
            convert: DisputeEvidence::class,
        );
    }

    /**
     * @api
     *
     * List the evidences of a dispute, newest first.
     *
     * @param string $disputeID Dispute ID
     * @param array{pageNumber?: int, pageSize?: int}|EvidenceListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultPageNumberPagination<DisputeEvidence>>
     *
     * @throws APIException
     */
    public function list(
        string $disputeID,
        array|EvidenceListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = EvidenceListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['disputes/%1$s/evidences', $disputeID],
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page_number', 'pageSize' => 'page_size']
            ),
            options: $options,
            convert: DisputeEvidence::class,
            page: DefaultPageNumberPagination::class,
        );
    }
}
