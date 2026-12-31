<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels\UpsellOfferCondition;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\UpsellFunnels\UpsellOfferCondition\ProductBoughtIn\Params;

/**
 * The first payment has one of `product_ids`. The funnel trigger must be a collection.
 *
 * @phpstan-import-type ParamsShape from \Dodopayments\UpsellFunnels\UpsellOfferCondition\ProductBoughtIn\Params
 *
 * @phpstan-type ProductBoughtInShape = array{
 *   kind: 'product_bought_in', params: Params|ParamsShape
 * }
 */
final class ProductBoughtIn implements BaseModel
{
    /** @use SdkModel<ProductBoughtInShape> */
    use SdkModel;

    /** @var 'product_bought_in' $kind */
    #[Required]
    public string $kind = 'product_bought_in';

    /**
     * The first payment has one of `product_ids`. The funnel trigger must be a collection.
     */
    #[Required]
    public Params $params;

    /**
     * `new ProductBoughtIn()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ProductBoughtIn::with(params: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ProductBoughtIn)->withParams(...)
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
     * @param Params|ParamsShape $params
     */
    public static function with(Params|array $params): self
    {
        $self = new self;

        $self['params'] = $params;

        return $self;
    }

    /**
     * @param 'product_bought_in' $kind
     */
    public function withKind(string $kind): self
    {
        $self = clone $this;
        $self['kind'] = $kind;

        return $self;
    }

    /**
     * The first payment has one of `product_ids`. The funnel trigger must be a collection.
     *
     * @param Params|ParamsShape $params
     */
    public function withParams(Params|array $params): self
    {
        $self = clone $this;
        $self['params'] = $params;

        return $self;
    }
}
