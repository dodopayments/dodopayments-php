<?php

declare(strict_types=1);

namespace Dodopayments\AuditLogs\AuditEntry;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-type ContextShape = array{
 *   businessID: string, brandID?: string|null, liveMode?: bool|null
 * }
 */
final class Context implements BaseModel
{
    /** @use SdkModel<ContextShape> */
    use SdkModel;

    #[Required('business_id')]
    public string $businessID;

    #[Optional('brand_id', nullable: true)]
    public ?string $brandID;

    /**
     * Null for an entry with no mode. Such an entry is in each mode.
     */
    #[Optional('live_mode', nullable: true)]
    public ?bool $liveMode;

    /**
     * `new Context()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Context::with(businessID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Context)->withBusinessID(...)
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
        string $businessID,
        ?string $brandID = null,
        ?bool $liveMode = null
    ): self {
        $self = new self;

        $self['businessID'] = $businessID;

        null !== $brandID && $self['brandID'] = $brandID;
        null !== $liveMode && $self['liveMode'] = $liveMode;

        return $self;
    }

    public function withBusinessID(string $businessID): self
    {
        $self = clone $this;
        $self['businessID'] = $businessID;

        return $self;
    }

    public function withBrandID(?string $brandID): self
    {
        $self = clone $this;
        $self['brandID'] = $brandID;

        return $self;
    }

    /**
     * Null for an entry with no mode. Such an entry is in each mode.
     */
    public function withLiveMode(?bool $liveMode): self
    {
        $self = clone $this;
        $self['liveMode'] = $liveMode;

        return $self;
    }
}
