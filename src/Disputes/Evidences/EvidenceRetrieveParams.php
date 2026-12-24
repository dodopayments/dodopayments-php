<?php

declare(strict_types=1);

namespace Dodopayments\Disputes\Evidences;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * Get one evidence of a dispute.
 *
 * @see Dodopayments\Services\Disputes\EvidencesService::retrieve()
 *
 * @phpstan-type EvidenceRetrieveParamsShape = array{disputeID: string}
 */
final class EvidenceRetrieveParams implements BaseModel
{
    /** @use SdkModel<EvidenceRetrieveParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $disputeID;

    /**
     * `new EvidenceRetrieveParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * EvidenceRetrieveParams::with(disputeID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new EvidenceRetrieveParams)->withDisputeID(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(string $disputeID): self
    {
        $self = new self;

        $self['disputeID'] = $disputeID;

        return $self;
    }

    public function withDisputeID(string $disputeID): self
    {
        $self = clone $this;
        $self['disputeID'] = $disputeID;

        return $self;
    }
}
