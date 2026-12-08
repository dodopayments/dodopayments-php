<?php

declare(strict_types=1);

namespace Dodopayments\CheckoutSessions;

use Dodopayments\CheckoutSessions\ProductItemReq\CreditEntitlement;
use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type CheckoutAddonShape from \Dodopayments\CheckoutSessions\CheckoutAddon
 * @phpstan-import-type CreditEntitlementShape from \Dodopayments\CheckoutSessions\ProductItemReq\CreditEntitlement
 *
 * @phpstan-type ProductItemReqShape = array{
 *   productID: string,
 *   quantity: int,
 *   addons?: list<CheckoutAddon|CheckoutAddonShape>|null,
 *   amount?: int|null,
 *   creditEntitlements?: list<CreditEntitlement|CreditEntitlementShape>|null,
 * }
 */
final class ProductItemReq implements BaseModel
{
    /** @use SdkModel<ProductItemReqShape> */
    use SdkModel;

    /**
     * unique id of the product.
     */
    #[Required('product_id')]
    public string $productID;

    #[Required]
    public int $quantity;

    /**
     * The add-ons of this product line. A subscription line bills them on each renewal. A
     * one-time line charges them one time.
     *
     * @var list<CheckoutAddon>|null $addons
     */
    #[Optional(list: CheckoutAddon::class, nullable: true)]
    public ?array $addons;

    /**
     * Amount the customer pays if pay_what_you_want is enabled. If disabled then amount will be ignored
     * Represented in the lowest denomination of the currency (e.g., cents for USD).
     * For example, to charge $1.00, pass `100`.
     * Only applicable for one time payments.
     *
     * If amount is not set for pay_what_you_want product,
     * customer is allowed to select the amount.
     */
    #[Optional(nullable: true)]
    public ?int $amount;

    /**
     * Per-checkout-session overrides for credit entitlements already attached
     * to this product. Each entry overrides the `credits_amount` granted by the
     * referenced credit entitlement when this checkout session is fulfilled.
     * The credit_entitlement_id must already be attached to the product.
     *
     * @var list<CreditEntitlement>|null $creditEntitlements
     */
    #[Optional(
        'credit_entitlements',
        list: CreditEntitlement::class,
        nullable: true
    )]
    public ?array $creditEntitlements;

    /**
     * `new ProductItemReq()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ProductItemReq::with(productID: ..., quantity: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ProductItemReq)->withProductID(...)->withQuantity(...)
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
     * @param list<CheckoutAddon|CheckoutAddonShape>|null $addons
     * @param list<CreditEntitlement|CreditEntitlementShape>|null $creditEntitlements
     */
    public static function with(
        string $productID,
        int $quantity,
        ?array $addons = null,
        ?int $amount = null,
        ?array $creditEntitlements = null,
    ): self {
        $self = new self;

        $self['productID'] = $productID;
        $self['quantity'] = $quantity;

        null !== $addons && $self['addons'] = $addons;
        null !== $amount && $self['amount'] = $amount;
        null !== $creditEntitlements && $self['creditEntitlements'] = $creditEntitlements;

        return $self;
    }

    /**
     * unique id of the product.
     */
    public function withProductID(string $productID): self
    {
        $self = clone $this;
        $self['productID'] = $productID;

        return $self;
    }

    public function withQuantity(int $quantity): self
    {
        $self = clone $this;
        $self['quantity'] = $quantity;

        return $self;
    }

    /**
     * The add-ons of this product line. A subscription line bills them on each renewal. A
     * one-time line charges them one time.
     *
     * @param list<CheckoutAddon|CheckoutAddonShape>|null $addons
     */
    public function withAddons(?array $addons): self
    {
        $self = clone $this;
        $self['addons'] = $addons;

        return $self;
    }

    /**
     * Amount the customer pays if pay_what_you_want is enabled. If disabled then amount will be ignored
     * Represented in the lowest denomination of the currency (e.g., cents for USD).
     * For example, to charge $1.00, pass `100`.
     * Only applicable for one time payments.
     *
     * If amount is not set for pay_what_you_want product,
     * customer is allowed to select the amount.
     */
    public function withAmount(?int $amount): self
    {
        $self = clone $this;
        $self['amount'] = $amount;

        return $self;
    }

    /**
     * Per-checkout-session overrides for credit entitlements already attached
     * to this product. Each entry overrides the `credits_amount` granted by the
     * referenced credit entitlement when this checkout session is fulfilled.
     * The credit_entitlement_id must already be attached to the product.
     *
     * @param list<CreditEntitlement|CreditEntitlementShape>|null $creditEntitlements
     */
    public function withCreditEntitlements(?array $creditEntitlements): self
    {
        $self = clone $this;
        $self['creditEntitlements'] = $creditEntitlements;

        return $self;
    }
}
