<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts\Disputes;

use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Disputes\Evidences\DisputeEvidence;
use Dodopayments\Disputes\Evidences\EvidenceListParams;
use Dodopayments\Disputes\Evidences\EvidenceRetrieveParams;
use Dodopayments\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
interface EvidencesRawContract
{
    /**
     * @api
     *
     * @param string $evidenceID Evidence ID
     * @param array<string,mixed>|EvidenceRetrieveParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $disputeID Dispute ID
     * @param array<string,mixed>|EvidenceListParams $params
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
    ): BaseResponse;
}
