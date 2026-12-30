<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Disputes\DisputeListParams\DisputeStage;
use Dodopayments\Disputes\DisputeListParams\DisputeStatus;
use Dodopayments\Disputes\DisputeListResponse;
use Dodopayments\Disputes\Evidences\EvidenceFileInput;
use Dodopayments\Disputes\GetDispute;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\DisputesContract;
use Dodopayments\Services\Disputes\EvidenceFilesService;
use Dodopayments\Services\Disputes\EvidencesService;

/**
 * @phpstan-import-type EvidenceFileInputShape from \Dodopayments\Disputes\Evidences\EvidenceFileInput
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class DisputesService implements DisputesContract
{
    /**
     * @api
     */
    public DisputesRawService $raw;

    /**
     * @api
     */
    public EvidencesService $evidences;

    /**
     * @api
     */
    public EvidenceFilesService $evidenceFiles;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new DisputesRawService($client);
        $this->evidences = new EvidencesService($client);
        $this->evidenceFiles = new EvidenceFilesService($client);
    }

    /**
     * @api
     *
     * @param string $disputeID Dispute Id
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $disputeID,
        RequestOptions|array|null $requestOptions = null
    ): GetDispute {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($disputeID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param \DateTimeInterface $createdAtGte Get events after this created time
     * @param \DateTimeInterface $createdAtLte Get events created before this time
     * @param string $customerID Filter by customer_id
     * @param DisputeStage|value-of<DisputeStage> $disputeStage Filter by dispute stage
     * @param DisputeStatus|value-of<DisputeStatus> $disputeStatus Filter by dispute status
     * @param int $pageNumber Page number default is 0
     * @param int $pageSize Page size default is 10 max is 100
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultPageNumberPagination<DisputeListResponse>
     *
     * @throws APIException
     */
    public function list(
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        ?string $customerID = null,
        DisputeStage|string|null $disputeStage = null,
        DisputeStatus|string|null $disputeStatus = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultPageNumberPagination {
        $params = Util::removeNulls(
            [
                'createdAtGte' => $createdAtGte,
                'createdAtLte' => $createdAtLte,
                'customerID' => $customerID,
                'disputeStage' => $disputeStage,
                'disputeStatus' => $disputeStatus,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Accept an open dispute.
     *
     * @param string $disputeID Dispute ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function accept(
        string $disputeID,
        RequestOptions|array|null $requestOptions = null
    ): GetDispute {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->accept($disputeID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * If the dispute has a draft evidence from the dashboard, the draft becomes the evidence. Each
     * field that you send replaces the draft value. Each field that you do not send keeps the draft
     * value. A `files` list replaces the draft files.
     *
     * @param string $disputeID Dispute ID
     * @param list<EvidenceFileInput|EvidenceFileInputShape>|null $files The files of the evidence, a maximum of 10. Each file must be a PDF, JPG, PNG or ZIP file
     * of 5 MB or less. Get each `file_id` from `POST /disputes/{dispute_id}/evidence-files`.
     * @param string|null $productServiceDetails details about the product or the service
     * @param string|null $productType the type of the product or of the service
     * @param string|null $reasonToWin the reason that the merchant gives to win the dispute
     * @param string|null $remarks remarks about the evidence
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function challenge(
        string $disputeID,
        ?array $files = null,
        ?string $productServiceDetails = null,
        ?string $productType = null,
        ?string $reasonToWin = null,
        ?string $remarks = null,
        RequestOptions|array|null $requestOptions = null,
    ): GetDispute {
        $params = Util::removeNulls(
            [
                'files' => $files,
                'productServiceDetails' => $productServiceDetails,
                'productType' => $productType,
                'reasonToWin' => $reasonToWin,
                'remarks' => $remarks,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->challenge($disputeID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
