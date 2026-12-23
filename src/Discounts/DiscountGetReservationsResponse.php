<?php

declare(strict_types=1);

namespace Dodopayments\Discounts;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Discounts\DiscountGetReservationsResponse\Item;

/**
 * The open holds of a discount code, newest first, a maximum of 100.
 *
 * @phpstan-import-type ItemShape from \Dodopayments\Discounts\DiscountGetReservationsResponse\Item
 *
 * @phpstan-type DiscountGetReservationsResponseShape = array{
 *   items: list<Item|ItemShape>
 * }
 */
final class DiscountGetReservationsResponse implements BaseModel
{
    /** @use SdkModel<DiscountGetReservationsResponseShape> */
    use SdkModel;

    /**
     * Unpaid payments that hold one use of the code each.
     *
     * @var list<Item> $items
     */
    #[Required(list: Item::class)]
    public array $items;

    /**
     * `new DiscountGetReservationsResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DiscountGetReservationsResponse::with(items: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DiscountGetReservationsResponse)->withItems(...)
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
     * @param list<Item|ItemShape> $items
     */
    public static function with(array $items): self
    {
        $self = new self;

        $self['items'] = $items;

        return $self;
    }

    /**
     * Unpaid payments that hold one use of the code each.
     *
     * @param list<Item|ItemShape> $items
     */
    public function withItems(array $items): self
    {
        $self = clone $this;
        $self['items'] = $items;

        return $self;
    }
}
