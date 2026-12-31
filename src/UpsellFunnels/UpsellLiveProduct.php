<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-type UpsellLiveProductShape = array{
 *   funnelID: string,
 *   funnelName: string,
 *   productID: string,
 *   collectionID?: string|null,
 * }
 */
final class UpsellLiveProduct implements BaseModel
{
    /** @use SdkModel<UpsellLiveProductShape> */
    use SdkModel;

    #[Required('funnel_id')]
    public string $funnelID;

    #[Required('funnel_name')]
    public string $funnelName;

    #[Required('product_id')]
    public string $productID;

    /**
     * The trigger collection, when the funnel holds the product through a collection.
     */
    #[Optional('collection_id', nullable: true)]
    public ?string $collectionID;

    /**
     * `new UpsellLiveProduct()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellLiveProduct::with(funnelID: ..., funnelName: ..., productID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellLiveProduct)
     *   ->withFunnelID(...)
     *   ->withFunnelName(...)
     *   ->withProductID(...)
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
        string $funnelID,
        string $funnelName,
        string $productID,
        ?string $collectionID = null,
    ): self {
        $self = new self;

        $self['funnelID'] = $funnelID;
        $self['funnelName'] = $funnelName;
        $self['productID'] = $productID;

        null !== $collectionID && $self['collectionID'] = $collectionID;

        return $self;
    }

    public function withFunnelID(string $funnelID): self
    {
        $self = clone $this;
        $self['funnelID'] = $funnelID;

        return $self;
    }

    public function withFunnelName(string $funnelName): self
    {
        $self = clone $this;
        $self['funnelName'] = $funnelName;

        return $self;
    }

    public function withProductID(string $productID): self
    {
        $self = clone $this;
        $self['productID'] = $productID;

        return $self;
    }

    /**
     * The trigger collection, when the funnel holds the product through a collection.
     */
    public function withCollectionID(?string $collectionID): self
    {
        $self = clone $this;
        $self['collectionID'] = $collectionID;

        return $self;
    }
}
