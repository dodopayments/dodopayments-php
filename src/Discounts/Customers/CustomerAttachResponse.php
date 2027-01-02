<?php

declare(strict_types=1);

namespace Dodopayments\Discounts\Customers;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type DiscountCustomerShape from \Dodopayments\Discounts\Customers\DiscountCustomer
 *
 * @phpstan-type CustomerAttachResponseShape = array{
 *   items: list<DiscountCustomer|DiscountCustomerShape>
 * }
 */
final class CustomerAttachResponse implements BaseModel
{
    /** @use SdkModel<CustomerAttachResponseShape> */
    use SdkModel;

    /** @var list<DiscountCustomer> $items */
    #[Required(list: DiscountCustomer::class)]
    public array $items;

    /**
     * `new CustomerAttachResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CustomerAttachResponse::with(items: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CustomerAttachResponse)->withItems(...)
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
     * @param list<DiscountCustomer|DiscountCustomerShape> $items
     */
    public static function with(array $items): self
    {
        $self = new self;

        $self['items'] = $items;

        return $self;
    }

    /**
     * @param list<DiscountCustomer|DiscountCustomerShape> $items
     */
    public function withItems(array $items): self
    {
        $self = clone $this;
        $self['items'] = $items;

        return $self;
    }
}
