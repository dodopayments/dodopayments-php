<?php

declare(strict_types=1);

namespace Dodopayments\Entitlements\Grants;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Entitlements\Grants\GrantUpdateParams\LicenseKey;

/**
 * PATCH /entitlements/{id}/grants/{grant_id} (public API). Only a license key grant that has a
 * key accepts it.
 *
 * @see Dodopayments\Services\Entitlements\GrantsService::update()
 *
 * @phpstan-import-type LicenseKeyShape from \Dodopayments\Entitlements\Grants\GrantUpdateParams\LicenseKey
 *
 * @phpstan-type GrantUpdateParamsShape = array{
 *   id: string,
 *   licenseKey?: null|LicenseKey|LicenseKeyShape,
 *   subscriptionID?: string|null,
 * }
 */
final class GrantUpdateParams implements BaseModel
{
    /** @use SdkModel<GrantUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $id;

    /**
     * The fields of the license key of the grant.
     */
    #[Optional('license_key', nullable: true)]
    public ?LicenseKey $licenseKey;

    /**
     * Links the grant and its license key to a subscription of the same customer. The
     * subscription then turns the key off and on, and Dodo makes no second key for it. You
     * cannot send `null`.
     */
    #[Optional('subscription_id', nullable: true)]
    public ?string $subscriptionID;

    /**
     * `new GrantUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * GrantUpdateParams::with(id: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new GrantUpdateParams)->withID(...)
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
     * @param LicenseKey|LicenseKeyShape|null $licenseKey
     */
    public static function with(
        string $id,
        LicenseKey|array|null $licenseKey = null,
        ?string $subscriptionID = null,
    ): self {
        $self = new self;

        $self['id'] = $id;

        null !== $licenseKey && $self['licenseKey'] = $licenseKey;
        null !== $subscriptionID && $self['subscriptionID'] = $subscriptionID;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The fields of the license key of the grant.
     *
     * @param LicenseKey|LicenseKeyShape|null $licenseKey
     */
    public function withLicenseKey(LicenseKey|array|null $licenseKey): self
    {
        $self = clone $this;
        $self['licenseKey'] = $licenseKey;

        return $self;
    }

    /**
     * Links the grant and its license key to a subscription of the same customer. The
     * subscription then turns the key off and on, and Dodo makes no second key for it. You
     * cannot send `null`.
     */
    public function withSubscriptionID(?string $subscriptionID): self
    {
        $self = clone $this;
        $self['subscriptionID'] = $subscriptionID;

        return $self;
    }
}
