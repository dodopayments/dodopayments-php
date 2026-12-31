<?php

declare(strict_types=1);

namespace Dodopayments\Disputes;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Disputes\Evidences\EvidenceFileInput;

/**
 * If the dispute has a draft evidence from the dashboard, the draft becomes the evidence. Each
 * field that you send replaces the draft value. Each field that you do not send keeps the draft
 * value. A `files` list replaces the draft files.
 *
 * @see Dodopayments\Services\DisputesService::challenge()
 *
 * @phpstan-import-type EvidenceFileInputShape from \Dodopayments\Disputes\Evidences\EvidenceFileInput
 *
 * @phpstan-type DisputeChallengeParamsShape = array{
 *   files?: list<EvidenceFileInput|EvidenceFileInputShape>|null,
 *   productServiceDetails?: string|null,
 *   productType?: string|null,
 *   reasonToWin?: string|null,
 *   remarks?: string|null,
 * }
 */
final class DisputeChallengeParams implements BaseModel
{
    /** @use SdkModel<DisputeChallengeParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The files of the evidence, a maximum of 10. Each file must be a PDF, JPG, PNG or ZIP file
     * of 5 MB or less. Get each `file_id` from `POST /disputes/{dispute_id}/evidence-files`.
     *
     * @var list<EvidenceFileInput>|null $files
     */
    #[Optional(list: EvidenceFileInput::class, nullable: true)]
    public ?array $files;

    /**
     * Details about the product or the service.
     */
    #[Optional('product_service_details', nullable: true)]
    public ?string $productServiceDetails;

    /**
     * The type of the product or of the service.
     */
    #[Optional('product_type', nullable: true)]
    public ?string $productType;

    /**
     * The reason that the merchant gives to win the dispute.
     */
    #[Optional('reason_to_win', nullable: true)]
    public ?string $reasonToWin;

    /**
     * Remarks about the evidence.
     */
    #[Optional(nullable: true)]
    public ?string $remarks;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<EvidenceFileInput|EvidenceFileInputShape>|null $files
     */
    public static function with(
        ?array $files = null,
        ?string $productServiceDetails = null,
        ?string $productType = null,
        ?string $reasonToWin = null,
        ?string $remarks = null,
    ): self {
        $self = new self;

        null !== $files && $self['files'] = $files;
        null !== $productServiceDetails && $self['productServiceDetails'] = $productServiceDetails;
        null !== $productType && $self['productType'] = $productType;
        null !== $reasonToWin && $self['reasonToWin'] = $reasonToWin;
        null !== $remarks && $self['remarks'] = $remarks;

        return $self;
    }

    /**
     * The files of the evidence, a maximum of 10. Each file must be a PDF, JPG, PNG or ZIP file
     * of 5 MB or less. Get each `file_id` from `POST /disputes/{dispute_id}/evidence-files`.
     *
     * @param list<EvidenceFileInput|EvidenceFileInputShape>|null $files
     */
    public function withFiles(?array $files): self
    {
        $self = clone $this;
        $self['files'] = $files;

        return $self;
    }

    /**
     * Details about the product or the service.
     */
    public function withProductServiceDetails(
        ?string $productServiceDetails
    ): self {
        $self = clone $this;
        $self['productServiceDetails'] = $productServiceDetails;

        return $self;
    }

    /**
     * The type of the product or of the service.
     */
    public function withProductType(?string $productType): self
    {
        $self = clone $this;
        $self['productType'] = $productType;

        return $self;
    }

    /**
     * The reason that the merchant gives to win the dispute.
     */
    public function withReasonToWin(?string $reasonToWin): self
    {
        $self = clone $this;
        $self['reasonToWin'] = $reasonToWin;

        return $self;
    }

    /**
     * Remarks about the evidence.
     */
    public function withRemarks(?string $remarks): self
    {
        $self = clone $this;
        $self['remarks'] = $remarks;

        return $self;
    }
}
