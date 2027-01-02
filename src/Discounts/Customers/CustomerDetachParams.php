<?php

declare(strict_types=1);

namespace Dodopayments\Discounts\Customers;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * DELETE /discounts/{discount_id}/customers/{customer_id}.
 *
 * @see Dodopayments\Services\Discounts\CustomersService::detach()
 *
 * @phpstan-type CustomerDetachParamsShape = array{discountID: string}
 */
final class CustomerDetachParams implements BaseModel
{
    /** @use SdkModel<CustomerDetachParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $discountID;

    /**
     * `new CustomerDetachParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CustomerDetachParams::with(discountID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CustomerDetachParams)->withDiscountID(...)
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
    public static function with(string $discountID): self
    {
        $self = new self;

        $self['discountID'] = $discountID;

        return $self;
    }

    public function withDiscountID(string $discountID): self
    {
        $self = clone $this;
        $self['discountID'] = $discountID;

        return $self;
    }
}
