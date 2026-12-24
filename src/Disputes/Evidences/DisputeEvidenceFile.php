<?php

declare(strict_types=1);

namespace Dodopayments\Disputes\Evidences;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * A file of the evidence in a response.
 *
 * @phpstan-type DisputeEvidenceFileShape = array{
 *   fileID: string,
 *   contentType?: string|null,
 *   evidenceType?: null|EvidenceFileType|value-of<EvidenceFileType>,
 *   fileName?: string|null,
 *   sizeBytes?: int|null,
 * }
 */
final class DisputeEvidenceFile implements BaseModel
{
    /** @use SdkModel<DisputeEvidenceFileShape> */
    use SdkModel;

    /**
     * The ID of the file. Only the dashboard can download the file.
     */
    #[Required('file_id')]
    public string $fileID;

    /**
     * The content type of the file, for example `application/pdf`. Null for a file of an
     * evidence from before the file list.
     */
    #[Optional('content_type', nullable: true)]
    public ?string $contentType;

    /**
     * The type of the file.
     *
     * @var value-of<EvidenceFileType>|null $evidenceType
     */
    #[Optional('evidence_type', enum: EvidenceFileType::class, nullable: true)]
    public ?string $evidenceType;

    /**
     * The file name. Null for a file of an evidence from before the file list.
     */
    #[Optional('file_name', nullable: true)]
    public ?string $fileName;

    /**
     * The size of the file in bytes. Null for a file of an evidence from before the file list.
     */
    #[Optional('size_bytes', nullable: true)]
    public ?int $sizeBytes;

    /**
     * `new DisputeEvidenceFile()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DisputeEvidenceFile::with(fileID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DisputeEvidenceFile)->withFileID(...)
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
     * @param EvidenceFileType|value-of<EvidenceFileType>|null $evidenceType
     */
    public static function with(
        string $fileID,
        ?string $contentType = null,
        EvidenceFileType|string|null $evidenceType = null,
        ?string $fileName = null,
        ?int $sizeBytes = null,
    ): self {
        $self = new self;

        $self['fileID'] = $fileID;

        null !== $contentType && $self['contentType'] = $contentType;
        null !== $evidenceType && $self['evidenceType'] = $evidenceType;
        null !== $fileName && $self['fileName'] = $fileName;
        null !== $sizeBytes && $self['sizeBytes'] = $sizeBytes;

        return $self;
    }

    /**
     * The ID of the file. Only the dashboard can download the file.
     */
    public function withFileID(string $fileID): self
    {
        $self = clone $this;
        $self['fileID'] = $fileID;

        return $self;
    }

    /**
     * The content type of the file, for example `application/pdf`. Null for a file of an
     * evidence from before the file list.
     */
    public function withContentType(?string $contentType): self
    {
        $self = clone $this;
        $self['contentType'] = $contentType;

        return $self;
    }

    /**
     * The type of the file.
     *
     * @param EvidenceFileType|value-of<EvidenceFileType>|null $evidenceType
     */
    public function withEvidenceType(
        EvidenceFileType|string|null $evidenceType
    ): self {
        $self = clone $this;
        $self['evidenceType'] = $evidenceType;

        return $self;
    }

    /**
     * The file name. Null for a file of an evidence from before the file list.
     */
    public function withFileName(?string $fileName): self
    {
        $self = clone $this;
        $self['fileName'] = $fileName;

        return $self;
    }

    /**
     * The size of the file in bytes. Null for a file of an evidence from before the file list.
     */
    public function withSizeBytes(?int $sizeBytes): self
    {
        $self = clone $this;
        $self['sizeBytes'] = $sizeBytes;

        return $self;
    }
}
