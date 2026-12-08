<?php

declare(strict_types=1);

namespace Dodopayments\AuditLogs\AuditEntry;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * Null for an entry with no error.
 *
 * @phpstan-type ErrorShape = array{code?: string|null, message?: string|null}
 */
final class Error implements BaseModel
{
    /** @use SdkModel<ErrorShape> */
    use SdkModel;

    #[Optional(nullable: true)]
    public ?string $code;

    #[Optional(nullable: true)]
    public ?string $message;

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
        ?string $code = null,
        ?string $message = null
    ): self {
        $self = new self;

        null !== $code && $self['code'] = $code;
        null !== $message && $self['message'] = $message;

        return $self;
    }

    public function withCode(?string $code): self
    {
        $self = clone $this;
        $self['code'] = $code;

        return $self;
    }

    public function withMessage(?string $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }
}
