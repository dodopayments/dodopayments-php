<?php

declare(strict_types=1);

namespace Dodopayments\Disputes\Evidences;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type DisputeEvidenceFileShape from \Dodopayments\Disputes\Evidences\DisputeEvidenceFile
 *
 * @phpstan-type DisputeEvidenceShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   files: list<DisputeEvidenceFile|DisputeEvidenceFileShape>,
 *   accessLogID?: string|null,
 *   disputeID?: string|null,
 *   evidenceDocID?: string|null,
 *   productServiceDetails?: string|null,
 *   productType?: string|null,
 *   reasonToWin?: string|null,
 *   remarks?: string|null,
 * }
 */
final class DisputeEvidence implements BaseModel
{
    /** @use SdkModel<DisputeEvidenceShape> */
    use SdkModel;

    /**
     * Unique identifier for the evidence record.
     */
    #[Required]
    public string $id;

    /**
     * When the evidence was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The files of the evidence. For an evidence from before the file list, the files are
     * `evidence_doc_id` and `access_log_id`.
     *
     * @var list<DisputeEvidenceFile> $files
     */
    #[Required(list: DisputeEvidenceFile::class)]
    public array $files;

    /**
     * UUID of the access log.
     */
    #[Optional('access_log_id', nullable: true)]
    public ?string $accessLogID;

    /**
     * The dispute ID this evidence is associated with.
     */
    #[Optional('dispute_id', nullable: true)]
    public ?string $disputeID;

    /**
     * UUID of the evidence document.
     */
    #[Optional('evidence_doc_id', nullable: true)]
    public ?string $evidenceDocID;

    /**
     * Details about the product or service.
     */
    #[Optional('product_service_details', nullable: true)]
    public ?string $productServiceDetails;

    /**
     * Product type.
     */
    #[Optional('product_type', nullable: true)]
    public ?string $productType;

    /**
     * Reason why the merchant believes they should win the dispute.
     */
    #[Optional('reason_to_win', nullable: true)]
    public ?string $reasonToWin;

    /**
     * Remarks about the evidence.
     */
    #[Optional(nullable: true)]
    public ?string $remarks;

    /**
     * `new DisputeEvidence()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DisputeEvidence::with(id: ..., createdAt: ..., files: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DisputeEvidence)->withID(...)->withCreatedAt(...)->withFiles(...)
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
     *
     * @param list<DisputeEvidenceFile|DisputeEvidenceFileShape> $files
     */
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        array $files,
        ?string $accessLogID = null,
        ?string $disputeID = null,
        ?string $evidenceDocID = null,
        ?string $productServiceDetails = null,
        ?string $productType = null,
        ?string $reasonToWin = null,
        ?string $remarks = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['files'] = $files;

        null !== $accessLogID && $self['accessLogID'] = $accessLogID;
        null !== $disputeID && $self['disputeID'] = $disputeID;
        null !== $evidenceDocID && $self['evidenceDocID'] = $evidenceDocID;
        null !== $productServiceDetails && $self['productServiceDetails'] = $productServiceDetails;
        null !== $productType && $self['productType'] = $productType;
        null !== $reasonToWin && $self['reasonToWin'] = $reasonToWin;
        null !== $remarks && $self['remarks'] = $remarks;

        return $self;
    }

    /**
     * Unique identifier for the evidence record.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * When the evidence was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The files of the evidence. For an evidence from before the file list, the files are
     * `evidence_doc_id` and `access_log_id`.
     *
     * @param list<DisputeEvidenceFile|DisputeEvidenceFileShape> $files
     */
    public function withFiles(array $files): self
    {
        $self = clone $this;
        $self['files'] = $files;

        return $self;
    }

    /**
     * UUID of the access log.
     */
    public function withAccessLogID(?string $accessLogID): self
    {
        $self = clone $this;
        $self['accessLogID'] = $accessLogID;

        return $self;
    }

    /**
     * The dispute ID this evidence is associated with.
     */
    public function withDisputeID(?string $disputeID): self
    {
        $self = clone $this;
        $self['disputeID'] = $disputeID;

        return $self;
    }

    /**
     * UUID of the evidence document.
     */
    public function withEvidenceDocID(?string $evidenceDocID): self
    {
        $self = clone $this;
        $self['evidenceDocID'] = $evidenceDocID;

        return $self;
    }

    /**
     * Details about the product or service.
     */
    public function withProductServiceDetails(
        ?string $productServiceDetails
    ): self {
        $self = clone $this;
        $self['productServiceDetails'] = $productServiceDetails;

        return $self;
    }

    /**
     * Product type.
     */
    public function withProductType(?string $productType): self
    {
        $self = clone $this;
        $self['productType'] = $productType;

        return $self;
    }

    /**
     * Reason why the merchant believes they should win the dispute.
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
