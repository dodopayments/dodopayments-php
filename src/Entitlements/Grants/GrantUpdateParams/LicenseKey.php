<?php

declare(strict_types=1);

namespace Dodopayments\Entitlements\Grants\GrantUpdateParams;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The fields of the license key of the grant.
 *
 * @phpstan-type LicenseKeyShape = array{externalLicenseID?: string|null}
 */
final class LicenseKey implements BaseModel
{
    /** @use SdkModel<LicenseKeyShape> */
    use SdkModel;

    /**
     * The ID of the license key on the platform that you used before Dodo. It must be unique
     * in your business. Use `null` to remove the ID, or omit this field to leave it unchanged.
     */
    #[Optional('external_license_id', nullable: true)]
    public ?string $externalLicenseID;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?string $externalLicenseID = null): self
    {
        $self = new self;

        null !== $externalLicenseID && $self['externalLicenseID'] = $externalLicenseID;

        return $self;
    }

    /**
     * The ID of the license key on the platform that you used before Dodo. It must be unique
     * in your business. Use `null` to remove the ID, or omit this field to leave it unchanged.
     */
    public function withExternalLicenseID(?string $externalLicenseID): self
    {
        $self = clone $this;
        $self['externalLicenseID'] = $externalLicenseID;

        return $self;
    }
}
