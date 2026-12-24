<?php

declare(strict_types=1);

namespace Dodopayments\Disputes\EvidenceFiles;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The upload URL of one evidence file.
 *
 * @phpstan-type EvidenceFileUploadShape = array{
 *   expiresAt: \DateTimeInterface, fileID: string, uploadURL: string
 * }
 */
final class EvidenceFileUpload implements BaseModel
{
    /** @use SdkModel<EvidenceFileUploadShape> */
    use SdkModel;

    /**
     * The time after which the upload URL is not valid.
     */
    #[Required('expires_at')]
    public \DateTimeInterface $expiresAt;

    /**
     * The ID of the evidence file. Put this ID in `files` of `POST /disputes/{dispute_id}/challenge`.
     */
    #[Required('file_id')]
    public string $fileID;

    /**
     * Send the file bytes to this URL with an HTTP PUT request before `expires_at`.
     * The file must be a PDF, JPG, PNG or ZIP file of a maximum of 5 MB.
     */
    #[Required('upload_url')]
    public string $uploadURL;

    /**
     * `new EvidenceFileUpload()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * EvidenceFileUpload::with(expiresAt: ..., fileID: ..., uploadURL: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new EvidenceFileUpload)
     *   ->withExpiresAt(...)
     *   ->withFileID(...)
     *   ->withUploadURL(...)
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
    public static function with(
        \DateTimeInterface $expiresAt,
        string $fileID,
        string $uploadURL
    ): self {
        $self = new self;

        $self['expiresAt'] = $expiresAt;
        $self['fileID'] = $fileID;
        $self['uploadURL'] = $uploadURL;

        return $self;
    }

    /**
     * The time after which the upload URL is not valid.
     */
    public function withExpiresAt(\DateTimeInterface $expiresAt): self
    {
        $self = clone $this;
        $self['expiresAt'] = $expiresAt;

        return $self;
    }

    /**
     * The ID of the evidence file. Put this ID in `files` of `POST /disputes/{dispute_id}/challenge`.
     */
    public function withFileID(string $fileID): self
    {
        $self = clone $this;
        $self['fileID'] = $fileID;

        return $self;
    }

    /**
     * Send the file bytes to this URL with an HTTP PUT request before `expires_at`.
     * The file must be a PDF, JPG, PNG or ZIP file of a maximum of 5 MB.
     */
    public function withUploadURL(string $uploadURL): self
    {
        $self = clone $this;
        $self['uploadURL'] = $uploadURL;

        return $self;
    }
}
