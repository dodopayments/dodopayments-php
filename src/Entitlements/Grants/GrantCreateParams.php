<?php

declare(strict_types=1);

namespace Dodopayments\Entitlements\Grants;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * POST /entitlements/{id}/grants (public API). Gives a digital files or feature flag
 * entitlement to a customer with no payment, for example to a customer that you imported.
 *
 * @see Dodopayments\Services\Entitlements\GrantsService::create()
 *
 * @phpstan-type GrantCreateParamsShape = array{
 *   customerID: string, subscriptionID?: string|null
 * }
 */
final class GrantCreateParams implements BaseModel
{
    /** @use SdkModel<GrantCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The customer that gets the entitlement.
     */
    #[Required('customer_id')]
    public string $customerID;

    /**
     * A subscription of the customer whose current product has the entitlement. The grant then
     * follows the subscription: Dodo revokes it on hold and restores it on resume. Omit it for a
     * grant that stays until you revoke it.
     */
    #[Optional('subscription_id', nullable: true)]
    public ?string $subscriptionID;

    /**
     * `new GrantCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * GrantCreateParams::with(customerID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new GrantCreateParams)->withCustomerID(...)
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
        string $customerID,
        ?string $subscriptionID = null
    ): self {
        $self = new self;

        $self['customerID'] = $customerID;

        null !== $subscriptionID && $self['subscriptionID'] = $subscriptionID;

        return $self;
    }

    /**
     * The customer that gets the entitlement.
     */
    public function withCustomerID(string $customerID): self
    {
        $self = clone $this;
        $self['customerID'] = $customerID;

        return $self;
    }

    /**
     * A subscription of the customer whose current product has the entitlement. The grant then
     * follows the subscription: Dodo revokes it on hold and restores it on resume. Omit it for a
     * grant that stays until you revoke it.
     */
    public function withSubscriptionID(?string $subscriptionID): self
    {
        $self = clone $this;
        $self['subscriptionID'] = $subscriptionID;

        return $self;
    }
}
