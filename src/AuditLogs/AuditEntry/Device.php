<?php

declare(strict_types=1);

namespace Dodopayments\AuditLogs\AuditEntry;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-type DeviceShape = array{id?: string|null, userAgent?: string|null}
 */
final class Device implements BaseModel
{
    /** @use SdkModel<DeviceShape> */
    use SdkModel;

    /**
     * A hash of the Device ID.
     */
    #[Optional(nullable: true)]
    public ?string $id;

    #[Optional('user_agent', nullable: true)]
    public ?string $userAgent;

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
        ?string $id = null,
        ?string $userAgent = null
    ): self {
        $self = new self;

        null !== $id && $self['id'] = $id;
        null !== $userAgent && $self['userAgent'] = $userAgent;

        return $self;
    }

    /**
     * A hash of the Device ID.
     */
    public function withID(?string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    public function withUserAgent(?string $userAgent): self
    {
        $self = clone $this;
        $self['userAgent'] = $userAgent;

        return $self;
    }
}
