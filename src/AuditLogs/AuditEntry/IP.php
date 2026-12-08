<?php

declare(strict_types=1);

namespace Dodopayments\AuditLogs\AuditEntry;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The client IP address and its location.
 *
 * @phpstan-type IPShape = array{
 *   address?: string|null,
 *   city?: string|null,
 *   country?: string|null,
 *   latitude?: float|null,
 *   longitude?: float|null,
 * }
 */
final class IP implements BaseModel
{
    /** @use SdkModel<IPShape> */
    use SdkModel;

    #[Optional(nullable: true)]
    public ?string $address;

    #[Optional(nullable: true)]
    public ?string $city;

    #[Optional(nullable: true)]
    public ?string $country;

    #[Optional(nullable: true)]
    public ?float $latitude;

    #[Optional(nullable: true)]
    public ?float $longitude;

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
        ?string $address = null,
        ?string $city = null,
        ?string $country = null,
        ?float $latitude = null,
        ?float $longitude = null,
    ): self {
        $self = new self;

        null !== $address && $self['address'] = $address;
        null !== $city && $self['city'] = $city;
        null !== $country && $self['country'] = $country;
        null !== $latitude && $self['latitude'] = $latitude;
        null !== $longitude && $self['longitude'] = $longitude;

        return $self;
    }

    public function withAddress(?string $address): self
    {
        $self = clone $this;
        $self['address'] = $address;

        return $self;
    }

    public function withCity(?string $city): self
    {
        $self = clone $this;
        $self['city'] = $city;

        return $self;
    }

    public function withCountry(?string $country): self
    {
        $self = clone $this;
        $self['country'] = $country;

        return $self;
    }

    public function withLatitude(?float $latitude): self
    {
        $self = clone $this;
        $self['latitude'] = $latitude;

        return $self;
    }

    public function withLongitude(?float $longitude): self
    {
        $self = clone $this;
        $self['longitude'] = $longitude;

        return $self;
    }
}
