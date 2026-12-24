<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts\Disputes;

use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Disputes\Evidences\DisputeEvidence;
use Dodopayments\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
interface EvidencesContract
{
    /**
     * @api
     *
     * @param string $evidenceID Evidence ID
     * @param string $disputeID Dispute ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $evidenceID,
        string $disputeID,
        RequestOptions|array|null $requestOptions = null,
    ): DisputeEvidence;

    /**
     * @api
     *
     * @param string $disputeID Dispute ID
     * @param int $pageNumber Page number default is 0
     * @param int $pageSize Page size default is 10 max is 100
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultPageNumberPagination<DisputeEvidence>
     *
     * @throws APIException
     */
    public function list(
        string $disputeID,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultPageNumberPagination;
}
