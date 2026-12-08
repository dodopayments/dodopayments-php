<?php

declare(strict_types=1);

namespace Dodopayments\AuditLogs\AuditEntry;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * Null for an entry with no recorded response.
 *
 * @phpstan-type ResponseShape = array{
 *   bodyBytes: int, httpStatus: int, body?: string|null, headers?: mixed
 * }
 */
final class Response implements BaseModel
{
    /** @use SdkModel<ResponseShape> */
    use SdkModel;

    /**
     * The size of the response body in bytes.
     */
    #[Required('body_bytes')]
    public int $bodyBytes;

    #[Required('http_status')]
    public int $httpStatus;

    /**
     * Only the detail route gives this field. Null for an entry with no stored body.
     */
    #[Optional(nullable: true)]
    public ?string $body;

    /**
     * Only the detail route gives this field. Null for an entry with no stored headers.
     */
    #[Optional(nullable: true)]
    public mixed $headers;

    /**
     * `new Response()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Response::with(bodyBytes: ..., httpStatus: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Response)->withBodyBytes(...)->withHTTPStatus(...)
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
        int $bodyBytes,
        int $httpStatus,
        ?string $body = null,
        mixed $headers = null
    ): self {
        $self = new self;

        $self['bodyBytes'] = $bodyBytes;
        $self['httpStatus'] = $httpStatus;

        null !== $body && $self['body'] = $body;
        null !== $headers && $self['headers'] = $headers;

        return $self;
    }

    /**
     * The size of the response body in bytes.
     */
    public function withBodyBytes(int $bodyBytes): self
    {
        $self = clone $this;
        $self['bodyBytes'] = $bodyBytes;

        return $self;
    }

    public function withHTTPStatus(int $httpStatus): self
    {
        $self = clone $this;
        $self['httpStatus'] = $httpStatus;

        return $self;
    }

    /**
     * Only the detail route gives this field. Null for an entry with no stored body.
     */
    public function withBody(?string $body): self
    {
        $self = clone $this;
        $self['body'] = $body;

        return $self;
    }

    /**
     * Only the detail route gives this field. Null for an entry with no stored headers.
     */
    public function withHeaders(mixed $headers): self
    {
        $self = clone $this;
        $self['headers'] = $headers;

        return $self;
    }
}
