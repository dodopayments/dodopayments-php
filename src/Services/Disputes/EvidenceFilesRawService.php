<?php

declare(strict_types=1);

namespace Dodopayments\Services\Disputes;

use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Disputes\EvidenceFiles\EvidenceFileUpload;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\Disputes\EvidenceFilesRawContract;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class EvidenceFilesRawService implements EvidenceFilesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Create an upload URL for one evidence file of the dispute. Upload the file to this URL.
     * Then send its `file_id` in the challenge request.
     *
     * @param string $disputeID Dispute ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<EvidenceFileUpload>
     *
     * @throws APIException
     */
    public function create(
        string $disputeID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['disputes/%1$s/evidence-files', $disputeID],
            options: $requestOptions,
            convert: EvidenceFileUpload::class,
        );
    }
}
