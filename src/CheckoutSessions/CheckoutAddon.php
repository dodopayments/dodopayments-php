<?php

declare(strict_types=1);

namespace Dodopayments\CheckoutSessions;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * One add-on of a checkout session line.
 *
 * @phpstan-type CheckoutAddonShape = array{
 *   addonID: string, quantity: int, maxQuantity?: int|null, minQuantity?: int|null
 * }
 */
final class CheckoutAddon implements BaseModel
{
    /** @use SdkModel<CheckoutAddonShape> */
    use SdkModel;

    #[Required('addon_id')]
    public string $addonID;

    /**
     * Number of units of this addon.
     */
    #[Required]
    public int $quantity;

    /**
     * The maximum quantity of this add-on for this session, for one unit of the product. It
     * replaces the add-on maximum. Omit it to keep the add-on maximum.
     */
    #[Optional('max_quantity', nullable: true)]
    public ?int $maxQuantity;

    /**
     * The minimum quantity of this add-on for this session, for one unit of the product. It
     * replaces the add-on minimum. Omit it to keep the add-on minimum.
     */
    #[Optional('min_quantity', nullable: true)]
    public ?int $minQuantity;

    /**
     * `new CheckoutAddon()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CheckoutAddon::with(addonID: ..., quantity: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CheckoutAddon)->withAddonID(...)->withQuantity(...)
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
        int $quantity,
        ?int $maxQuantity = null,
        ?int $minQuantity = null,
    ): self {
        $self = new self;

        $self['addonID'] = $addonID;
        $self['quantity'] = $quantity;

        null !== $maxQuantity && $self['maxQuantity'] = $maxQuantity;
        null !== $minQuantity && $self['minQuantity'] = $minQuantity;

        return $self;
    }

    public function withAddonID(string $addonID): self
    {
        $self = clone $this;
        $self['addonID'] = $addonID;

        return $self;
    }

    /**
     * Number of units of this addon.
     */
    public function withQuantity(int $quantity): self
    {
        $self = clone $this;
        $self['quantity'] = $quantity;

        return $self;
    }

    /**
     * The maximum quantity of this add-on for this session, for one unit of the product. It
     * replaces the add-on maximum. Omit it to keep the add-on maximum.
     */
    public function withMaxQuantity(?int $maxQuantity): self
    {
        $self = clone $this;
        $self['maxQuantity'] = $maxQuantity;

        return $self;
    }

    /**
     * The minimum quantity of this add-on for this session, for one unit of the product. It
     * replaces the add-on minimum. Omit it to keep the add-on minimum.
     */
    public function withMinQuantity(?int $minQuantity): self
    {
        $self = clone $this;
        $self['minQuantity'] = $minQuantity;

        return $self;
    }
}
