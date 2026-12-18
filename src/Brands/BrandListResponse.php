<?php

declare(strict_types=1);

namespace Dodopayments\Brands;

use Dodopayments\Brands\BrandListResponse\WebsiteDomain;
use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type BrandShape from \Dodopayments\Brands\Brand
 * @phpstan-import-type WebsiteDomainShape from \Dodopayments\Brands\BrandListResponse\WebsiteDomain
 *
 * @phpstan-type BrandListResponseShape = array{
 *   items: list<Brand|BrandShape>,
 *   websiteDomains?: list<WebsiteDomain|WebsiteDomainShape>|null,
 * }
 */
final class BrandListResponse implements BaseModel
{
    /** @use SdkModel<BrandListResponseShape> */
    use SdkModel;

    /**
     * List of brands for this business.
     *
     * @var list<Brand> $items
     */
    #[Required(list: Brand::class)]
    public array $items;

    /**
     * The active website domains of the business, the oldest first. The `brand_id` of each
     * domain is its brand, and the business id is the primary brand. The response does not have
     * this field while website approval is not available.
     *
     * @var list<WebsiteDomain>|null $websiteDomains
     */
    #[Optional('website_domains', list: WebsiteDomain::class)]
    public ?array $websiteDomains;

    /**
     * `new BrandListResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BrandListResponse::with(items: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BrandListResponse)->withItems(...)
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
     * @param list<Brand|BrandShape> $items
     * @param list<WebsiteDomain|WebsiteDomainShape>|null $websiteDomains
     */
    public static function with(
        array $items,
        ?array $websiteDomains = null
    ): self {
        $self = new self;

        $self['items'] = $items;

        null !== $websiteDomains && $self['websiteDomains'] = $websiteDomains;

        return $self;
    }

    /**
     * List of brands for this business.
     *
     * @param list<Brand|BrandShape> $items
     */
    public function withItems(array $items): self
    {
        $self = clone $this;
        $self['items'] = $items;

        return $self;
    }

    /**
     * The active website domains of the business, the oldest first. The `brand_id` of each
     * domain is its brand, and the business id is the primary brand. The response does not have
     * this field while website approval is not available.
     *
     * @param list<WebsiteDomain|WebsiteDomainShape> $websiteDomains
     */
    public function withWebsiteDomains(array $websiteDomains): self
    {
        $self = clone $this;
        $self['websiteDomains'] = $websiteDomains;

        return $self;
    }
}
