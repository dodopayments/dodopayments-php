<?php

declare(strict_types=1);

namespace Dodopayments\CheckoutSessions\CheckoutSessionPreviewResponse\ProductCart;

use Dodopayments\CheckoutSessions\CheckoutSessionPreviewResponse\ProductCart\CreditEntitlement\Overage;
use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * Minimal credit entitlement info shown at checkout — what credits the customer will receive.
 *
 * @phpstan-import-type OverageShape from \Dodopayments\CheckoutSessions\CheckoutSessionPreviewResponse\ProductCart\CreditEntitlement\Overage
 *
 * @phpstan-type CreditEntitlementShape = array{
 *   creditEntitlementID: string,
 *   creditEntitlementName: string,
 *   creditEntitlementUnit: string,
 *   creditsAmount: string,
 *   overage?: null|Overage|OverageShape,
 * }
 */
final class CreditEntitlement implements BaseModel
{
    /** @use SdkModel<CreditEntitlementShape> */
    use SdkModel;

    /**
     * ID of the credit entitlement.
     */
    #[Required('credit_entitlement_id')]
    public string $creditEntitlementID;

    /**
     * Name of the credit entitlement.
     */
    #[Required('credit_entitlement_name')]
    public string $creditEntitlementName;

    /**
     * Unit label (e.g. "API Calls", "Tokens").
     */
    #[Required('credit_entitlement_unit')]
    public string $creditEntitlementUnit;

    /**
     * Number of credits granted.
     */
    #[Required('credits_amount')]
    public string $creditsAmount;

    /**
     * Price of each credit used beyond the balance. Null when overage is not billed.
     */
    #[Optional(nullable: true)]
    public ?Overage $overage;

    /**
     * `new CreditEntitlement()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CreditEntitlement::with(
     *   creditEntitlementID: ...,
     *   creditEntitlementName: ...,
     *   creditEntitlementUnit: ...,
     *   creditsAmount: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CreditEntitlement)
     *   ->withCreditEntitlementID(...)
     *   ->withCreditEntitlementName(...)
     *   ->withCreditEntitlementUnit(...)
     *   ->withCreditsAmount(...)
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
     * @param Overage|OverageShape|null $overage
     */
    public static function with(
        string $creditEntitlementID,
        string $creditEntitlementName,
        string $creditEntitlementUnit,
        string $creditsAmount,
        Overage|array|null $overage = null,
    ): self {
        $self = new self;

        $self['creditEntitlementID'] = $creditEntitlementID;
        $self['creditEntitlementName'] = $creditEntitlementName;
        $self['creditEntitlementUnit'] = $creditEntitlementUnit;
        $self['creditsAmount'] = $creditsAmount;

        null !== $overage && $self['overage'] = $overage;

        return $self;
    }

    /**
     * ID of the credit entitlement.
     */
    public function withCreditEntitlementID(string $creditEntitlementID): self
    {
        $self = clone $this;
        $self['creditEntitlementID'] = $creditEntitlementID;

        return $self;
    }

    /**
     * Name of the credit entitlement.
     */
    public function withCreditEntitlementName(
        string $creditEntitlementName
    ): self {
        $self = clone $this;
        $self['creditEntitlementName'] = $creditEntitlementName;

        return $self;
    }

    /**
     * Unit label (e.g. "API Calls", "Tokens").
     */
    public function withCreditEntitlementUnit(
        string $creditEntitlementUnit
    ): self {
        $self = clone $this;
        $self['creditEntitlementUnit'] = $creditEntitlementUnit;

        return $self;
    }

    /**
     * Number of credits granted.
     */
    public function withCreditsAmount(string $creditsAmount): self
    {
        $self = clone $this;
        $self['creditsAmount'] = $creditsAmount;

        return $self;
    }

    /**
     * Price of each credit used beyond the balance. Null when overage is not billed.
     *
     * @param Overage|OverageShape|null $overage
     */
    public function withOverage(Overage|array|null $overage): self
    {
        $self = clone $this;
        $self['overage'] = $overage;

        return $self;
    }
}
