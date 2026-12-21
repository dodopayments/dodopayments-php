<?php

declare(strict_types=1);

namespace Dodopayments\CheckoutSessions\CheckoutSessionPreviewResponse\ProductCart;

use Dodopayments\Addons\AddonPricingModel;
use Dodopayments\Addons\PriceBreakdown;
use Dodopayments\CheckoutSessions\AppliedDiscount;
use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\TaxCategory;

/**
 * @phpstan-import-type AppliedDiscountShape from \Dodopayments\CheckoutSessions\AppliedDiscount
 * @phpstan-import-type PriceBreakdownShape from \Dodopayments\Addons\PriceBreakdown
 *
 * @phpstan-type AddonShape = array{
 *   addonID: string,
 *   currency: Currency|value-of<Currency>,
 *   discountedPrice: int,
 *   maxQuantityReached: bool,
 *   name: string,
 *   ogCurrency: Currency|value-of<Currency>,
 *   ogPrice: int,
 *   pricingModel: AddonPricingModel|value-of<AddonPricingModel>,
 *   quantity: int,
 *   singleQuantityPrice: int,
 *   taxCategory: TaxCategory|value-of<TaxCategory>,
 *   taxInclusive: bool,
 *   taxRate: int,
 *   appliedDiscounts?: list<AppliedDiscount|AppliedDiscountShape>|null,
 *   billingStartsAt?: \DateTimeInterface|null,
 *   description?: string|null,
 *   discountAmount?: int|null,
 *   priceBreakdown?: null|PriceBreakdown|PriceBreakdownShape,
 *   tax?: int|null,
 * }
 */
final class Addon implements BaseModel
{
    /** @use SdkModel<AddonShape> */
    use SdkModel;

    #[Required('addon_id')]
    public string $addonID;

    /** @var value-of<Currency> $currency */
    #[Required(enum: Currency::class)]
    public string $currency;

    #[Required('discounted_price')]
    public int $discountedPrice;

    /**
     * True when one more unit of this addon puts the cart above the cart value limit of the
     * business. False when the limit does not apply to the business.
     */
    #[Required('max_quantity_reached')]
    public bool $maxQuantityReached;

    #[Required]
    public string $name;

    /** @var value-of<Currency> $ogCurrency */
    #[Required('og_currency', enum: Currency::class)]
    public string $ogCurrency;

    #[Required('og_price')]
    public int $ogPrice;

    /**
     * The pricing model of the addon.
     *
     * @var value-of<AddonPricingModel> $pricingModel
     */
    #[Required('pricing_model', enum: AddonPricingModel::class)]
    public string $pricingModel;

    #[Required]
    public int $quantity;

    /**
     * Per-unit price in `currency`, converted and adaptive-priced but pre-tax
     * and pre-discount (both depend on quantity and the rest of the cart).
     * Set even when `quantity` is 0, so the checkout page can price the addon
     * before the buyer has selected any.
     */
    #[Required('single_quantity_price')]
    public int $singleQuantityPrice;

    /**
     * Represents the different categories of taxation applicable to various products and services.
     *
     * @var value-of<TaxCategory> $taxCategory
     */
    #[Required('tax_category', enum: TaxCategory::class)]
    public string $taxCategory;

    #[Required('tax_inclusive')]
    public bool $taxInclusive;

    #[Required('tax_rate')]
    public int $taxRate;

    /**
     * The codes that reduce this add-on line, with the deduction of each code on the line.
     * Absent when the add-on discounts are off.
     *
     * @var list<AppliedDiscount>|null $appliedDiscounts
     */
    #[Optional('applied_discounts', list: AppliedDiscount::class, nullable: true)]
    public ?array $appliedDiscounts;

    /**
     * The trial end, when the add-on bills from the trial end: an At trial end add-on of a
     * subscription in a trial. Absent in each other case.
     */
    #[Optional('billing_starts_at', nullable: true)]
    public ?\DateTimeInterface $billingStartsAt;

    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * Percentage rate (basis points) of the applicable percentage code; null
     * for flat codes (their deduction is `og_price - discounted_price`).
     */
    #[Optional('discount_amount', nullable: true)]
    public ?int $discountAmount;

    /**
     * The tiers that set the line price, in the addon currency. Absent for a flat addon.
     */
    #[Optional('price_breakdown', nullable: true)]
    public ?PriceBreakdown $priceBreakdown;

    #[Optional(nullable: true)]
    public ?int $tax;

    /**
     * `new Addon()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Addon::with(
     *   addonID: ...,
     *   currency: ...,
     *   discountedPrice: ...,
     *   maxQuantityReached: ...,
     *   name: ...,
     *   ogCurrency: ...,
     *   ogPrice: ...,
     *   pricingModel: ...,
     *   quantity: ...,
     *   singleQuantityPrice: ...,
     *   taxCategory: ...,
     *   taxInclusive: ...,
     *   taxRate: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Addon)
     *   ->withAddonID(...)
     *   ->withCurrency(...)
     *   ->withDiscountedPrice(...)
     *   ->withMaxQuantityReached(...)
     *   ->withName(...)
     *   ->withOgCurrency(...)
     *   ->withOgPrice(...)
     *   ->withPricingModel(...)
     *   ->withQuantity(...)
     *   ->withSingleQuantityPrice(...)
     *   ->withTaxCategory(...)
     *   ->withTaxInclusive(...)
     *   ->withTaxRate(...)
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
     * @param Currency|value-of<Currency> $currency
     * @param Currency|value-of<Currency> $ogCurrency
     * @param AddonPricingModel|value-of<AddonPricingModel> $pricingModel
     * @param TaxCategory|value-of<TaxCategory> $taxCategory
     * @param list<AppliedDiscount|AppliedDiscountShape>|null $appliedDiscounts
     * @param PriceBreakdown|PriceBreakdownShape|null $priceBreakdown
     */
    public static function with(
        string $addonID,
        Currency|string $currency,
        int $discountedPrice,
        bool $maxQuantityReached,
        string $name,
        Currency|string $ogCurrency,
        int $ogPrice,
        AddonPricingModel|string $pricingModel,
        int $quantity,
        int $singleQuantityPrice,
        TaxCategory|string $taxCategory,
        bool $taxInclusive,
        int $taxRate,
        ?array $appliedDiscounts = null,
        ?\DateTimeInterface $billingStartsAt = null,
        ?string $description = null,
        ?int $discountAmount = null,
        PriceBreakdown|array|null $priceBreakdown = null,
        ?int $tax = null,
    ): self {
        $self = new self;

        $self['addonID'] = $addonID;
        $self['currency'] = $currency;
        $self['discountedPrice'] = $discountedPrice;
        $self['maxQuantityReached'] = $maxQuantityReached;
        $self['name'] = $name;
        $self['ogCurrency'] = $ogCurrency;
        $self['ogPrice'] = $ogPrice;
        $self['pricingModel'] = $pricingModel;
        $self['quantity'] = $quantity;
        $self['singleQuantityPrice'] = $singleQuantityPrice;
        $self['taxCategory'] = $taxCategory;
        $self['taxInclusive'] = $taxInclusive;
        $self['taxRate'] = $taxRate;

        null !== $appliedDiscounts && $self['appliedDiscounts'] = $appliedDiscounts;
        null !== $billingStartsAt && $self['billingStartsAt'] = $billingStartsAt;
        null !== $description && $self['description'] = $description;
        null !== $discountAmount && $self['discountAmount'] = $discountAmount;
        null !== $priceBreakdown && $self['priceBreakdown'] = $priceBreakdown;
        null !== $tax && $self['tax'] = $tax;

        return $self;
    }

    public function withAddonID(string $addonID): self
    {
        $self = clone $this;
        $self['addonID'] = $addonID;

        return $self;
    }

    /**
     * @param Currency|value-of<Currency> $currency
     */
    public function withCurrency(Currency|string $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }

    public function withDiscountedPrice(int $discountedPrice): self
    {
        $self = clone $this;
        $self['discountedPrice'] = $discountedPrice;

        return $self;
    }

    /**
     * True when one more unit of this addon puts the cart above the cart value limit of the
     * business. False when the limit does not apply to the business.
     */
    public function withMaxQuantityReached(bool $maxQuantityReached): self
    {
        $self = clone $this;
        $self['maxQuantityReached'] = $maxQuantityReached;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * @param Currency|value-of<Currency> $ogCurrency
     */
    public function withOgCurrency(Currency|string $ogCurrency): self
    {
        $self = clone $this;
        $self['ogCurrency'] = $ogCurrency;

        return $self;
    }

    public function withOgPrice(int $ogPrice): self
    {
        $self = clone $this;
        $self['ogPrice'] = $ogPrice;

        return $self;
    }

    /**
     * The pricing model of the addon.
     *
     * @param AddonPricingModel|value-of<AddonPricingModel> $pricingModel
     */
    public function withPricingModel(
        AddonPricingModel|string $pricingModel
    ): self {
        $self = clone $this;
        $self['pricingModel'] = $pricingModel;

        return $self;
    }

    public function withQuantity(int $quantity): self
    {
        $self = clone $this;
        $self['quantity'] = $quantity;

        return $self;
    }

    /**
     * Per-unit price in `currency`, converted and adaptive-priced but pre-tax
     * and pre-discount (both depend on quantity and the rest of the cart).
     * Set even when `quantity` is 0, so the checkout page can price the addon
     * before the buyer has selected any.
     */
    public function withSingleQuantityPrice(int $singleQuantityPrice): self
    {
        $self = clone $this;
        $self['singleQuantityPrice'] = $singleQuantityPrice;

        return $self;
    }

    /**
     * Represents the different categories of taxation applicable to various products and services.
     *
     * @param TaxCategory|value-of<TaxCategory> $taxCategory
     */
    public function withTaxCategory(TaxCategory|string $taxCategory): self
    {
        $self = clone $this;
        $self['taxCategory'] = $taxCategory;

        return $self;
    }

    public function withTaxInclusive(bool $taxInclusive): self
    {
        $self = clone $this;
        $self['taxInclusive'] = $taxInclusive;

        return $self;
    }

    public function withTaxRate(int $taxRate): self
    {
        $self = clone $this;
        $self['taxRate'] = $taxRate;

        return $self;
    }

    /**
     * The codes that reduce this add-on line, with the deduction of each code on the line.
     * Absent when the add-on discounts are off.
     *
     * @param list<AppliedDiscount|AppliedDiscountShape>|null $appliedDiscounts
     */
    public function withAppliedDiscounts(?array $appliedDiscounts): self
    {
        $self = clone $this;
        $self['appliedDiscounts'] = $appliedDiscounts;

        return $self;
    }

    /**
     * The trial end, when the add-on bills from the trial end: an At trial end add-on of a
     * subscription in a trial. Absent in each other case.
     */
    public function withBillingStartsAt(
        ?\DateTimeInterface $billingStartsAt
    ): self {
        $self = clone $this;
        $self['billingStartsAt'] = $billingStartsAt;

        return $self;
    }

    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Percentage rate (basis points) of the applicable percentage code; null
     * for flat codes (their deduction is `og_price - discounted_price`).
     */
    public function withDiscountAmount(?int $discountAmount): self
    {
        $self = clone $this;
        $self['discountAmount'] = $discountAmount;

        return $self;
    }

    /**
     * The tiers that set the line price, in the addon currency. Absent for a flat addon.
     *
     * @param PriceBreakdown|PriceBreakdownShape|null $priceBreakdown
     */
    public function withPriceBreakdown(
        PriceBreakdown|array|null $priceBreakdown
    ): self {
        $self = clone $this;
        $self['priceBreakdown'] = $priceBreakdown;

        return $self;
    }

    public function withTax(?int $tax): self
    {
        $self = clone $this;
        $self['tax'] = $tax;

        return $self;
    }
}
