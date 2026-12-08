<?php

declare(strict_types=1);

namespace Dodopayments\AuditLogs\AuditEntry;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-type RequestShape = array{
 *   bodyBytes: int,
 *   id?: string|null,
 *   body?: string|null,
 *   endpoint?: string|null,
 *   headers?: mixed,
 *   method?: string|null,
 * }
 */
final class Request implements BaseModel
{
    /** @use SdkModel<RequestShape> */
    use SdkModel;

    /**
     * The size of the request body in bytes.
     */
    #[Required('body_bytes')]
    public int $bodyBytes;

    /**
     * The request ID.
     */
    #[Optional(nullable: true)]
    public ?string $id;

    /**
     * Only the detail route gives this field. Null for an entry with no stored body.
     */
    #[Optional(nullable: true)]
    public ?string $body;

    #[Optional(nullable: true)]
    public ?string $endpoint;

    /**
     * Only the detail route gives this field. Null for an entry with no stored headers.
     */
    #[Optional(nullable: true)]
    public mixed $headers;

    /**
     * Null for an entry with no request.
     */
    #[Optional(nullable: true)]
    public ?string $method;

    /**
     * `new Request()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Request::with(bodyBytes: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Request)->withBodyBytes(...)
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
        ?string $id = null,
        ?string $body = null,
        ?string $endpoint = null,
        mixed $headers = null,
        ?string $method = null,
    ): self {
        $self = new self;

        $self['bodyBytes'] = $bodyBytes;

        null !== $id && $self['id'] = $id;
        null !== $body && $self['body'] = $body;
        null !== $endpoint && $self['endpoint'] = $endpoint;
        null !== $headers && $self['headers'] = $headers;
        null !== $method && $self['method'] = $method;

        return $self;
    }

    /**
     * The size of the request body in bytes.
     */
    public function withBodyBytes(int $bodyBytes): self
    {
        $self = clone $this;
        $self['bodyBytes'] = $bodyBytes;

        return $self;
    }

    /**
     * The request ID.
     */
    public function withID(?string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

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

    public function withEndpoint(?string $endpoint): self
    {
        $self = clone $this;
        $self['endpoint'] = $endpoint;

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

    /**
     * Null for an entry with no request.
     */
    public function withMethod(?string $method): self
    {
        $self = clone $this;
        $self['method'] = $method;

        return $self;
    }
}
