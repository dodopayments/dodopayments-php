<?php

declare(strict_types=1);

namespace Dodopayments\Subscriptions\SubscriptionNewResponse;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Subscriptions\AddonCartResponseItem;

/**
 * @phpstan-import-type AddonCartResponseItemShape from \Dodopayments\Subscriptions\AddonCartResponseItem
 *
 * @phpstan-type OneTimeProductCartShape = array{
 *   productID: string,
 *   quantity: int,
 *   addons?: list<AddonCartResponseItem|AddonCartResponseItemShape>|null,
 * }
 */
final class OneTimeProductCart implements BaseModel
{
    /** @use SdkModel<OneTimeProductCartShape> */
    use SdkModel;

    #[Required('product_id')]
    public string $productID;

    #[Required]
    public int $quantity;

    /**
     * The add-ons of this product line. Empty when the line has no add-ons.
     *
     * @var list<AddonCartResponseItem>|null $addons
     */
    #[Optional(list: AddonCartResponseItem::class)]
    public ?array $addons;

    /**
     * `new OneTimeProductCart()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * OneTimeProductCart::with(productID: ..., quantity: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new OneTimeProductCart)->withProductID(...)->withQuantity(...)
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
     * @param list<AddonCartResponseItem|AddonCartResponseItemShape>|null $addons
     */
    public static function with(
        string $productID,
        int $quantity,
        ?array $addons = null
    ): self {
        $self = new self;

        $self['productID'] = $productID;
        $self['quantity'] = $quantity;

        null !== $addons && $self['addons'] = $addons;

        return $self;
    }

    public function withProductID(string $productID): self
    {
        $self = clone $this;
        $self['productID'] = $productID;

        return $self;
    }

    public function withQuantity(int $quantity): self
    {
        $self = clone $this;
        $self['quantity'] = $quantity;

        return $self;
    }

    /**
     * The add-ons of this product line. Empty when the line has no add-ons.
     *
     * @param list<AddonCartResponseItem|AddonCartResponseItemShape> $addons
     */
    public function withAddons(array $addons): self
    {
        $self = clone $this;
        $self['addons'] = $addons;

        return $self;
    }
}
