<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts\Disputes;

use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Disputes\EvidenceFiles\EvidenceFileUpload;
use Dodopayments\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
interface EvidenceFilesContract
{
    /**
     * @api
     *
     * @param string $disputeID Dispute ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $disputeID,
        RequestOptions|array|null $requestOptions = null
    ): EvidenceFileUpload;
}
