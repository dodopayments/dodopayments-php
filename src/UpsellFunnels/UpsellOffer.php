<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\UpsellFunnels\UpsellOfferCondition\CountryIn;
use Dodopayments\UpsellFunnels\UpsellOfferCondition\OneClickAvailable;
use Dodopayments\UpsellFunnels\UpsellOfferCondition\ProductBoughtIn;

/**
 * An offer of a version. A client can send the IDs back as the keys of a draft.
 *
 * @phpstan-import-type UpsellOfferConditionVariants from \Dodopayments\UpsellFunnels\UpsellOfferCondition
 * @phpstan-import-type UpsellOfferAddonShape from \Dodopayments\UpsellFunnels\UpsellOfferAddon
 * @phpstan-import-type UpsellOfferConditionShape from \Dodopayments\UpsellFunnels\UpsellOfferCondition
 *
 * @phpstan-type UpsellOfferShape = array{
 *   id: string,
 *   addons: list<UpsellOfferAddon|UpsellOfferAddonShape>,
 *   kind: UpsellOfferKind|value-of<UpsellOfferKind>,
 *   productID: string,
 *   accepted?: string|null,
 *   condition?: UpsellOfferConditionShape|null,
 *   declined?: string|null,
 *   discountID?: string|null,
 *   headline?: string|null,
 *   timerSeconds?: int|null,
 * }
 */
final class UpsellOffer implements BaseModel
{
    /** @use SdkModel<UpsellOfferShape> */
    use SdkModel;

    /**
     * The ID of the offer. Each save of the draft gives new IDs.
     */
    #[Required]
    public string $id;

    /** @var list<UpsellOfferAddon> $addons */
    #[Required(list: UpsellOfferAddon::class)]
    public array $addons;

    /**
     * `purchase` sells one more product. `upgrade` replaces the subscription of the first payment.
     *
     * @var value-of<UpsellOfferKind> $kind
     */
    #[Required(enum: UpsellOfferKind::class)]
    public string $kind;

    #[Required('product_id')]
    public string $productID;

    /**
     * The ID of the next offer after an accept.
     */
    #[Optional(nullable: true)]
    public ?string $accepted;

    /**
     * A customer who does not match the condition skips the offer.
     *
     * @var UpsellOfferConditionVariants|null $condition
     */
    #[Optional(union: UpsellOfferCondition::class, nullable: true)]
    public OneClickAvailable|CountryIn|ProductBoughtIn|null $condition;

    /**
     * The ID of the next offer after a decline, a skip or a timeout.
     */
    #[Optional(nullable: true)]
    public ?string $declined;

    #[Optional('discount_id', nullable: true)]
    public ?string $discountID;

    #[Optional(nullable: true)]
    public ?string $headline;

    /**
     * `null` means that the offer has no timer.
     */
    #[Optional('timer_seconds', nullable: true)]
    public ?int $timerSeconds;

    /**
     * `new UpsellOffer()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellOffer::with(id: ..., addons: ..., kind: ..., productID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellOffer)
     *   ->withID(...)
     *   ->withAddons(...)
     *   ->withKind(...)
     *   ->withProductID(...)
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
     * @param list<UpsellOfferAddon|UpsellOfferAddonShape> $addons
     * @param UpsellOfferKind|value-of<UpsellOfferKind> $kind
     * @param UpsellOfferConditionShape|null $condition
     */
    public static function with(
        string $id,
        array $addons,
        UpsellOfferKind|string $kind,
        string $productID,
        ?string $accepted = null,
        OneClickAvailable|array|CountryIn|ProductBoughtIn|null $condition = null,
        ?string $declined = null,
        ?string $discountID = null,
        ?string $headline = null,
        ?int $timerSeconds = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['addons'] = $addons;
        $self['kind'] = $kind;
        $self['productID'] = $productID;

        null !== $accepted && $self['accepted'] = $accepted;
        null !== $condition && $self['condition'] = $condition;
        null !== $declined && $self['declined'] = $declined;
        null !== $discountID && $self['discountID'] = $discountID;
        null !== $headline && $self['headline'] = $headline;
        null !== $timerSeconds && $self['timerSeconds'] = $timerSeconds;

        return $self;
    }

    /**
     * The ID of the offer. Each save of the draft gives new IDs.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * @param list<UpsellOfferAddon|UpsellOfferAddonShape> $addons
     */
    public function withAddons(array $addons): self
    {
        $self = clone $this;
        $self['addons'] = $addons;

        return $self;
    }

    /**
     * `purchase` sells one more product. `upgrade` replaces the subscription of the first payment.
     *
     * @param UpsellOfferKind|value-of<UpsellOfferKind> $kind
     */
    public function withKind(UpsellOfferKind|string $kind): self
    {
        $self = clone $this;
        $self['kind'] = $kind;

        return $self;
    }

    public function withProductID(string $productID): self
    {
        $self = clone $this;
        $self['productID'] = $productID;

        return $self;
    }

    /**
     * The ID of the next offer after an accept.
     */
    public function withAccepted(?string $accepted): self
    {
        $self = clone $this;
        $self['accepted'] = $accepted;

        return $self;
    }

    /**
     * A customer who does not match the condition skips the offer.
     *
     * @param UpsellOfferConditionShape|null $condition
     */
    public function withCondition(
        OneClickAvailable|array|CountryIn|ProductBoughtIn|null $condition
    ): self {
        $self = clone $this;
        $self['condition'] = $condition;

        return $self;
    }

    /**
     * The ID of the next offer after a decline, a skip or a timeout.
     */
    public function withDeclined(?string $declined): self
    {
        $self = clone $this;
        $self['declined'] = $declined;

        return $self;
    }

    public function withDiscountID(?string $discountID): self
    {
        $self = clone $this;
        $self['discountID'] = $discountID;

        return $self;
    }

    public function withHeadline(?string $headline): self
    {
        $self = clone $this;
        $self['headline'] = $headline;

        return $self;
    }

    /**
     * `null` means that the offer has no timer.
     */
    public function withTimerSeconds(?int $timerSeconds): self
    {
        $self = clone $this;
        $self['timerSeconds'] = $timerSeconds;

        return $self;
    }
}
