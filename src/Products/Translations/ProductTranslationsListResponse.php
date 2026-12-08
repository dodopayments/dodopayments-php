<?php

declare(strict_types=1);

namespace Dodopayments\Products\Translations;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The translations of a product.
 *
 * @phpstan-import-type ProductTranslationShape from \Dodopayments\Products\Translations\ProductTranslation
 *
 * @phpstan-type ProductTranslationsListResponseShape = array{
 *   items: list<ProductTranslation|ProductTranslationShape>
 * }
 */
final class ProductTranslationsListResponse implements BaseModel
{
    /** @use SdkModel<ProductTranslationsListResponseShape> */
    use SdkModel;

    /** @var list<ProductTranslation> $items */
    #[Required(list: ProductTranslation::class)]
    public array $items;

    /**
     * `new ProductTranslationsListResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ProductTranslationsListResponse::with(items: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ProductTranslationsListResponse)->withItems(...)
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
     * @param list<ProductTranslation|ProductTranslationShape> $items
     */
    public static function with(array $items): self
    {
        $self = new self;

        $self['items'] = $items;

        return $self;
    }

    /**
     * @param list<ProductTranslation|ProductTranslationShape> $items
     */
    public function withItems(array $items): self
    {
        $self = clone $this;
        $self['items'] = $items;

        return $self;
    }
}
