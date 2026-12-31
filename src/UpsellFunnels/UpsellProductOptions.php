<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The facts that a product picker shows. Publish makes the decision.
 *
 * @phpstan-import-type UpsellLiveCollectionShape from \Dodopayments\UpsellFunnels\UpsellLiveCollection
 * @phpstan-import-type UpsellLiveProductShape from \Dodopayments\UpsellFunnels\UpsellLiveProduct
 * @phpstan-import-type UpsellUpgradeProductShape from \Dodopayments\UpsellFunnels\UpsellUpgradeProduct
 *
 * @phpstan-type UpsellProductOptionsShape = array{
 *   liveCollections: list<UpsellLiveCollection|UpsellLiveCollectionShape>,
 *   liveProducts: list<UpsellLiveProduct|UpsellLiveProductShape>,
 *   upgradeProducts: list<UpsellUpgradeProduct|UpsellUpgradeProductShape>,
 * }
 */
final class UpsellProductOptions implements BaseModel
{
    /** @use SdkModel<UpsellProductOptionsShape> */
    use SdkModel;

    /**
     * Each active collection that is a live trigger, or that has a product with a live trigger. A
     * collection has one row for each funnel.
     *
     * @var list<UpsellLiveCollection> $liveCollections
     */
    #[Required('live_collections', list: UpsellLiveCollection::class)]
    public array $liveCollections;

    /**
     * Each product that a live funnel holds.
     *
     * @var list<UpsellLiveProduct> $liveProducts
     */
    #[Required('live_products', list: UpsellLiveProduct::class)]
    public array $liveProducts;

    /**
     * The products that can be an upgrade of `upgrade_from`. Empty without `upgrade_from`.
     *
     * @var list<UpsellUpgradeProduct> $upgradeProducts
     */
    #[Required('upgrade_products', list: UpsellUpgradeProduct::class)]
    public array $upgradeProducts;

    /**
     * `new UpsellProductOptions()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellProductOptions::with(
     *   liveCollections: ..., liveProducts: ..., upgradeProducts: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellProductOptions)
     *   ->withLiveCollections(...)
     *   ->withLiveProducts(...)
     *   ->withUpgradeProducts(...)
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
     * @param list<UpsellLiveCollection|UpsellLiveCollectionShape> $liveCollections
     * @param list<UpsellLiveProduct|UpsellLiveProductShape> $liveProducts
     * @param list<UpsellUpgradeProduct|UpsellUpgradeProductShape> $upgradeProducts
     */
    public static function with(
        array $liveCollections,
        array $liveProducts,
        array $upgradeProducts
    ): self {
        $self = new self;

        $self['liveCollections'] = $liveCollections;
        $self['liveProducts'] = $liveProducts;
        $self['upgradeProducts'] = $upgradeProducts;

        return $self;
    }

    /**
     * Each active collection that is a live trigger, or that has a product with a live trigger. A
     * collection has one row for each funnel.
     *
     * @param list<UpsellLiveCollection|UpsellLiveCollectionShape> $liveCollections
     */
    public function withLiveCollections(array $liveCollections): self
    {
        $self = clone $this;
        $self['liveCollections'] = $liveCollections;

        return $self;
    }

    /**
     * Each product that a live funnel holds.
     *
     * @param list<UpsellLiveProduct|UpsellLiveProductShape> $liveProducts
     */
    public function withLiveProducts(array $liveProducts): self
    {
        $self = clone $this;
        $self['liveProducts'] = $liveProducts;

        return $self;
    }

    /**
     * The products that can be an upgrade of `upgrade_from`. Empty without `upgrade_from`.
     *
     * @param list<UpsellUpgradeProduct|UpsellUpgradeProductShape> $upgradeProducts
     */
    public function withUpgradeProducts(array $upgradeProducts): self
    {
        $self = clone $this;
        $self['upgradeProducts'] = $upgradeProducts;

        return $self;
    }
}
