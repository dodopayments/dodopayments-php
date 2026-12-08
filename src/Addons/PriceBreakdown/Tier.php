<?php

declare(strict_types=1);

namespace Dodopayments\Addons\PriceBreakdown;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * One tier of a [`PriceBreakdown`].
 *
 * @phpstan-type TierShape = array{
 *   amount: int, min: int, quantity: int, unitPrice: int, max?: int|null
 * }
 */
final class Tier implements BaseModel
{
    /** @use SdkModel<TierShape> */
    use SdkModel;

    /**
     * `quantity` × `unit_price`, before discounts.
     */
    #[Required]
    public int $amount;

    #[Required]
    public int $min;

    /**
     * The units of the line in this tier. It is 0 when the quantity does not reach the tier.
     */
    #[Required]
    public int $quantity;

    /**
     * The price of one unit in this tier, in the lowest unit of the add-on currency.
     */
    #[Required('unit_price')]
    public int $unitPrice;

    /**
     * Null for the last tier.
     */
    #[Optional(nullable: true)]
    public ?int $max;

    /**
     * `new Tier()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Tier::with(amount: ..., min: ..., quantity: ..., unitPrice: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Tier)->withAmount(...)->withMin(...)->withQuantity(...)->withUnitPrice(...)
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
        int $amount,
        int $min,
        int $quantity,
        int $unitPrice,
        ?int $max = null
    ): self {
        $self = new self;

        $self['amount'] = $amount;
        $self['min'] = $min;
        $self['quantity'] = $quantity;
        $self['unitPrice'] = $unitPrice;

        null !== $max && $self['max'] = $max;

        return $self;
    }

    /**
     * `quantity` × `unit_price`, before discounts.
     */
    public function withAmount(int $amount): self
    {
        $self = clone $this;
        $self['amount'] = $amount;

        return $self;
    }

    public function withMin(int $min): self
    {
        $self = clone $this;
        $self['min'] = $min;

        return $self;
    }

    /**
     * The units of the line in this tier. It is 0 when the quantity does not reach the tier.
     */
    public function withQuantity(int $quantity): self
    {
        $self = clone $this;
        $self['quantity'] = $quantity;

        return $self;
    }

    /**
     * The price of one unit in this tier, in the lowest unit of the add-on currency.
     */
    public function withUnitPrice(int $unitPrice): self
    {
        $self = clone $this;
        $self['unitPrice'] = $unitPrice;

        return $self;
    }

    /**
     * Null for the last tier.
     */
    public function withMax(?int $max): self
    {
        $self = clone $this;
        $self['max'] = $max;

        return $self;
    }
}
