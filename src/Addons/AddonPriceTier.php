<?php

declare(strict_types=1);

namespace Dodopayments\Addons;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * One tier of a Volume or Graduated add-on.
 *
 * @phpstan-type AddonPriceTierShape = array{
 *   min: int, unitPrice: int, max?: int|null
 * }
 */
final class AddonPriceTier implements BaseModel
{
    /** @use SdkModel<AddonPriceTierShape> */
    use SdkModel;

    /**
     * The first quantity of the tier. The first tier starts at 1.
     */
    #[Required]
    public int $min;

    /**
     * The price of one unit in this tier, in the lowest unit of the add-on currency. It must
     * be 0 or more.
     */
    #[Required('unit_price')]
    public int $unitPrice;

    /**
     * The last quantity of the tier. Only the last tier has null, and it must have null.
     */
    #[Optional(nullable: true)]
    public ?int $max;

    /**
     * `new AddonPriceTier()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AddonPriceTier::with(min: ..., unitPrice: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AddonPriceTier)->withMin(...)->withUnitPrice(...)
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
        int $min,
        int $unitPrice,
        ?int $max = null
    ): self {
        $self = new self;

        $self['min'] = $min;
        $self['unitPrice'] = $unitPrice;

        null !== $max && $self['max'] = $max;

        return $self;
    }

    /**
     * The first quantity of the tier. The first tier starts at 1.
     */
    public function withMin(int $min): self
    {
        $self = clone $this;
        $self['min'] = $min;

        return $self;
    }

    /**
     * The price of one unit in this tier, in the lowest unit of the add-on currency. It must
     * be 0 or more.
     */
    public function withUnitPrice(int $unitPrice): self
    {
        $self = clone $this;
        $self['unitPrice'] = $unitPrice;

        return $self;
    }

    /**
     * The last quantity of the tier. Only the last tier has null, and it must have null.
     */
    public function withMax(?int $max): self
    {
        $self = clone $this;
        $self['max'] = $max;

        return $self;
    }
}
