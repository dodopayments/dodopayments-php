<?php

declare(strict_types=1);

namespace Dodopayments\Disputes\Evidences;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * A file of the evidence in the request.
 *
 * @phpstan-type EvidenceFileInputShape = array{
 *   fileID: string,
 *   fileName: string,
 *   evidenceType?: null|EvidenceFileType|value-of<EvidenceFileType>,
 * }
 */
final class EvidenceFileInput implements BaseModel
{
    /** @use SdkModel<EvidenceFileInputShape> */
    use SdkModel;

    /**
     * The ID of the uploaded file, from `POST /disputes/{dispute_id}/evidence-files` or
     * `POST /dashboard/private-files`.
     */
    #[Required('file_id')]
    public string $fileID;

    /**
     * The file name to show, for example `receipt.pdf`.
     */
    #[Required('file_name')]
    public string $fileName;

    /**
     * The type of the file.
     *
     * @var value-of<EvidenceFileType>|null $evidenceType
     */
    #[Optional('evidence_type', enum: EvidenceFileType::class, nullable: true)]
    public ?string $evidenceType;

    /**
     * `new EvidenceFileInput()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * EvidenceFileInput::with(fileID: ..., fileName: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new EvidenceFileInput)->withFileID(...)->withFileName(...)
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
        string $fileName,
        EvidenceFileType|string|null $evidenceType = null,
    ): self {
        $self = new self;

        $self['fileID'] = $fileID;
        $self['fileName'] = $fileName;

        null !== $evidenceType && $self['evidenceType'] = $evidenceType;

        return $self;
    }

    /**
     * The ID of the uploaded file, from `POST /disputes/{dispute_id}/evidence-files` or
     * `POST /dashboard/private-files`.
     */
    public function withFileID(string $fileID): self
    {
        $self = clone $this;
        $self['fileID'] = $fileID;

        return $self;
    }

    /**
     * The file name to show, for example `receipt.pdf`.
     */
    public function withFileName(string $fileName): self
    {
        $self = clone $this;
        $self['fileName'] = $fileName;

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
}
