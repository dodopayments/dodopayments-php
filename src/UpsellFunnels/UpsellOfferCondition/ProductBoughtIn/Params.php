<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels\UpsellOfferCondition\ProductBoughtIn;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The first payment has one of `product_ids`. The funnel trigger must be a collection.
 *
 * @phpstan-type ParamsShape = array{productIDs: list<string>}
 */
final class Params implements BaseModel
{
    /** @use SdkModel<ParamsShape> */
    use SdkModel;

    /** @var list<string> $productIDs */
    #[Required('product_ids', list: 'string')]
    public array $productIDs;

    /**
     * `new Params()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Params::with(productIDs: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Params)->withProductIDs(...)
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
     * @param list<string> $productIDs
     */
    public static function with(array $productIDs): self
    {
        $self = new self;

        $self['productIDs'] = $productIDs;

        return $self;
    }

    /**
     * @param list<string> $productIDs
     */
    public function withProductIDs(array $productIDs): self
    {
        $self = clone $this;
        $self['productIDs'] = $productIDs;

        return $self;
    }
}
