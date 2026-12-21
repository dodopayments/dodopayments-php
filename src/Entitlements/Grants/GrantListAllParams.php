<?php

declare(strict_types=1);

namespace Dodopayments\Entitlements\Grants;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * GET /entitlements/grants (public API).
 *
 * @see Dodopayments\Services\Entitlements\GrantsService::listAll()
 *
 * @phpstan-type GrantListAllParamsShape = array{
 *   externalLicenseID?: string|null, pageNumber?: int|null, pageSize?: int|null
 * }
 */
final class GrantListAllParams implements BaseModel
{
    /** @use SdkModel<GrantListAllParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Filter by the ID of the license key on the platform that you used before Dodo. The ID is
     * unique in your business, thus the list has zero or one grant.
     */
    #[Optional]
    public ?string $externalLicenseID;

    /**
     * Page number (default 0).
     */
    #[Optional]
    public ?int $pageNumber;

    /**
     * Page size (default 10, max 100).
     */
    #[Optional]
    public ?int $pageSize;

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
        ?string $externalLicenseID = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
    ): self {
        $self = new self;

        null !== $externalLicenseID && $self['externalLicenseID'] = $externalLicenseID;
        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * Filter by the ID of the license key on the platform that you used before Dodo. The ID is
     * unique in your business, thus the list has zero or one grant.
     */
    public function withExternalLicenseID(string $externalLicenseID): self
    {
        $self = clone $this;
        $self['externalLicenseID'] = $externalLicenseID;

        return $self;
    }

    /**
     * Page number (default 0).
     */
    public function withPageNumber(int $pageNumber): self
    {
        $self = clone $this;
        $self['pageNumber'] = $pageNumber;

        return $self;
    }

    /**
     * Page size (default 10, max 100).
     */
    public function withPageSize(int $pageSize): self
    {
        $self = clone $this;
        $self['pageSize'] = $pageSize;

        return $self;
    }
}
