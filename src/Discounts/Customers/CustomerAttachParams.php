<?php

declare(strict_types=1);

namespace Dodopayments\Discounts\Customers;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * Idempotently attaches customers to a discount's allowlist (backs
 * `customer_eligibility = 'specific'`). All `customer_ids` must already
 * exist in the caller's business; unknown/foreign ids reject the whole
 * request with 422.
 *
 * @see Dodopayments\Services\Discounts\CustomersService::attach()
 *
 * @phpstan-type CustomerAttachParamsShape = array{customerIDs: list<string>}
 */
final class CustomerAttachParams implements BaseModel
{
    /** @use SdkModel<CustomerAttachParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Customer IDs to attach (1..=1000). All must exist in the caller's business.
     *
     * @var list<string> $customerIDs
     */
    #[Required('customer_ids', list: 'string')]
    public array $customerIDs;

    /**
     * `new CustomerAttachParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CustomerAttachParams::with(customerIDs: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CustomerAttachParams)->withCustomerIDs(...)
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
     * @param list<string> $customerIDs
     */
    public static function with(array $customerIDs): self
    {
        $self = new self;

        $self['customerIDs'] = $customerIDs;

        return $self;
    }

    /**
     * Customer IDs to attach (1..=1000). All must exist in the caller's business.
     *
     * @param list<string> $customerIDs
     */
    public function withCustomerIDs(array $customerIDs): self
    {
        $self = clone $this;
        $self['customerIDs'] = $customerIDs;

        return $self;
    }
}
