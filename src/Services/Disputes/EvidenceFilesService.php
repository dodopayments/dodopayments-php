<?php

declare(strict_types=1);

namespace Dodopayments\Services\Disputes;

use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Disputes\EvidenceFiles\EvidenceFileUpload;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\Disputes\EvidenceFilesContract;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class EvidenceFilesService implements EvidenceFilesContract
{
    /**
     * @api
     */
    public EvidenceFilesRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new EvidenceFilesRawService($client);
    }

    /**
     * @api
     *
     * Create an upload URL for one evidence file of the dispute. Upload the file to this URL.
     * Then send its `file_id` in the challenge request.
     *
     * @param string $disputeID Dispute ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $disputeID,
        RequestOptions|array|null $requestOptions = null
    ): EvidenceFileUpload {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create($disputeID, requestOptions: $requestOptions);

        return $response->parse();
    }
}
