<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-type UpsellLiveCollectionShape = array{
 *   collectionID: string, funnelID: string, funnelName: string
 * }
 */
final class UpsellLiveCollection implements BaseModel
{
    /** @use SdkModel<UpsellLiveCollectionShape> */
    use SdkModel;

    #[Required('collection_id')]
    public string $collectionID;

    #[Required('funnel_id')]
    public string $funnelID;

    #[Required('funnel_name')]
    public string $funnelName;

    /**
     * `new UpsellLiveCollection()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellLiveCollection::with(collectionID: ..., funnelID: ..., funnelName: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellLiveCollection)
     *   ->withCollectionID(...)
     *   ->withFunnelID(...)
     *   ->withFunnelName(...)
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
        string $collectionID,
        string $funnelID,
        string $funnelName
    ): self {
        $self = new self;

        $self['collectionID'] = $collectionID;
        $self['funnelID'] = $funnelID;
        $self['funnelName'] = $funnelName;

        return $self;
    }

    public function withCollectionID(string $collectionID): self
    {
        $self = clone $this;
        $self['collectionID'] = $collectionID;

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
}
