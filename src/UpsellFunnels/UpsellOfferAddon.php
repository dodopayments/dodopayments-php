<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * An add-on that the customer can add to the offer product.
 *
 * @phpstan-type UpsellOfferAddonShape = array{
 *   addonID: string, defaultQuantity: int, maxQuantity: int
 * }
 */
final class UpsellOfferAddon implements BaseModel
{
    /** @use SdkModel<UpsellOfferAddonShape> */
    use SdkModel;

    #[Required('addon_id')]
    public string $addonID;

    /**
     * The quantity that the offer shows first.
     */
    #[Required('default_quantity')]
    public int $defaultQuantity;

    #[Required('max_quantity')]
    public int $maxQuantity;

    /**
     * `new UpsellOfferAddon()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellOfferAddon::with(addonID: ..., defaultQuantity: ..., maxQuantity: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellOfferAddon)
     *   ->withAddonID(...)
     *   ->withDefaultQuantity(...)
     *   ->withMaxQuantity(...)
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
        string $addonID,
        int $defaultQuantity,
        int $maxQuantity
    ): self {
        $self = new self;

        $self['addonID'] = $addonID;
        $self['defaultQuantity'] = $defaultQuantity;
        $self['maxQuantity'] = $maxQuantity;

        return $self;
    }

    public function withAddonID(string $addonID): self
    {
        $self = clone $this;
        $self['addonID'] = $addonID;

        return $self;
    }

    /**
     * The quantity that the offer shows first.
     */
    public function withDefaultQuantity(int $defaultQuantity): self
    {
        $self = clone $this;
        $self['defaultQuantity'] = $defaultQuantity;

        return $self;
    }

    public function withMaxQuantity(int $maxQuantity): self
    {
        $self = clone $this;
        $self['maxQuantity'] = $maxQuantity;

        return $self;
    }
}
