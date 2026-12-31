<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-type UpsellUpgradeProductShape = array{
 *   productID: string, name?: string|null
 * }
 */
final class UpsellUpgradeProduct implements BaseModel
{
    /** @use SdkModel<UpsellUpgradeProductShape> */
    use SdkModel;

    #[Required('product_id')]
    public string $productID;

    #[Optional(nullable: true)]
    public ?string $name;

    /**
     * `new UpsellUpgradeProduct()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellUpgradeProduct::with(productID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellUpgradeProduct)->withProductID(...)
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
    public static function with(string $productID, ?string $name = null): self
    {
        $self = new self;

        $self['productID'] = $productID;

        null !== $name && $self['name'] = $name;

        return $self;
    }

    public function withProductID(string $productID): self
    {
        $self = clone $this;
        $self['productID'] = $productID;

        return $self;
    }

    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
