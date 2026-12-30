<?php

declare(strict_types=1);

namespace Dodopayments\Services\Disputes;

use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Disputes\Evidences\DisputeEvidence;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\Disputes\EvidencesContract;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class EvidencesService implements EvidencesContract
{
    /**
     * @api
     */
    public EvidencesRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new EvidencesRawService($client);
    }

    /**
     * @api
     *
     * Get one evidence of a dispute.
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
    ): DisputeEvidence {
        $params = Util::removeNulls(['disputeID' => $disputeID]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($evidenceID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List the evidences of a dispute, newest first.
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
    ): DefaultPageNumberPagination {
        $params = Util::removeNulls(
            ['pageNumber' => $pageNumber, 'pageSize' => $pageSize]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($disputeID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
