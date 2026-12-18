<?php

declare(strict_types=1);

namespace Dodopayments\Subscriptions\SubscriptionPreviewChangePlanResponse\ImmediateCharge\LineItem;

use Dodopayments\Addons\AddonPricingModel;
use Dodopayments\Addons\PriceBreakdown;
use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\TaxCategory;

/**
 * @phpstan-import-type PriceBreakdownShape from \Dodopayments\Addons\PriceBreakdown
 *
 * @phpstan-type AddonShape = array{
 *   id: string,
 *   currency: Currency|value-of<Currency>,
 *   name: string,
 *   pricingModel: AddonPricingModel|value-of<AddonPricingModel>,
 *   prorationFactor: float,
 *   quantity: int,
 *   taxCategory: TaxCategory|value-of<TaxCategory>,
 *   taxInclusive: bool,
 *   taxRate: float,
 *   type: 'addon',
 *   unitPrice: int,
 *   description?: string|null,
 *   lineTotal?: int|null,
 *   priceBreakdown?: null|PriceBreakdown|PriceBreakdownShape,
 *   tax?: int|null,
 * }
 */
final class Addon implements BaseModel
{
    /** @use SdkModel<AddonShape> */
    use SdkModel;

    /** @var 'addon' $type */
    #[Required]
    public string $type = 'addon';

    #[Required]
    public string $id;

    /** @var value-of<Currency> $currency */
    #[Required(enum: Currency::class)]
    public string $currency;

    #[Required]
    public string $name;

    /**
     * The pricing model of the addon line.
     *
     * @var value-of<AddonPricingModel> $pricingModel
     */
    #[Required('pricing_model', enum: AddonPricingModel::class)]
    public string $pricingModel;

    #[Required('proration_factor')]
    public float $prorationFactor;

    #[Required]
    public int $quantity;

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
    public float $taxRate;

    #[Required('unit_price')]
    public int $unitPrice;

    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * The amount of the line in `currency` minor units, before `proration_factor`. Like
     * `unit_price`, it includes the tax when `tax_inclusive` is true. `tax` holds the tax of
     * the line. `unit_price` is rounded, so `unit_price` times `quantity` can differ from
     * this value.
     */
    #[Optional('line_total', nullable: true)]
    public ?int $lineTotal;

    /**
     * The tiers that set the line price, in the addon currency. Absent for a flat addon.
     * `unit_price` of a graduated addon is an average.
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
     *   id: ...,
     *   currency: ...,
     *   name: ...,
     *   pricingModel: ...,
     *   prorationFactor: ...,
     *   quantity: ...,
     *   taxCategory: ...,
     *   taxInclusive: ...,
     *   taxRate: ...,
     *   unitPrice: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Addon)
     *   ->withID(...)
     *   ->withCurrency(...)
     *   ->withName(...)
     *   ->withPricingModel(...)
     *   ->withProrationFactor(...)
     *   ->withQuantity(...)
     *   ->withTaxCategory(...)
     *   ->withTaxInclusive(...)
     *   ->withTaxRate(...)
     *   ->withUnitPrice(...)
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
     * @param AddonPricingModel|value-of<AddonPricingModel> $pricingModel
     * @param TaxCategory|value-of<TaxCategory> $taxCategory
     * @param PriceBreakdown|PriceBreakdownShape|null $priceBreakdown
     */
    public static function with(
        string $id,
        Currency|string $currency,
        string $name,
        AddonPricingModel|string $pricingModel,
        float $prorationFactor,
        int $quantity,
        TaxCategory|string $taxCategory,
        bool $taxInclusive,
        float $taxRate,
        int $unitPrice,
        ?string $description = null,
        ?int $lineTotal = null,
        PriceBreakdown|array|null $priceBreakdown = null,
        ?int $tax = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['currency'] = $currency;
        $self['name'] = $name;
        $self['pricingModel'] = $pricingModel;
        $self['prorationFactor'] = $prorationFactor;
        $self['quantity'] = $quantity;
        $self['taxCategory'] = $taxCategory;
        $self['taxInclusive'] = $taxInclusive;
        $self['taxRate'] = $taxRate;
        $self['unitPrice'] = $unitPrice;

        null !== $description && $self['description'] = $description;
        null !== $lineTotal && $self['lineTotal'] = $lineTotal;
        null !== $priceBreakdown && $self['priceBreakdown'] = $priceBreakdown;
        null !== $tax && $self['tax'] = $tax;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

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

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * The pricing model of the addon line.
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

    public function withProrationFactor(float $prorationFactor): self
    {
        $self = clone $this;
        $self['prorationFactor'] = $prorationFactor;

        return $self;
    }

    public function withQuantity(int $quantity): self
    {
        $self = clone $this;
        $self['quantity'] = $quantity;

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

    public function withTaxRate(float $taxRate): self
    {
        $self = clone $this;
        $self['taxRate'] = $taxRate;

        return $self;
    }

    /**
     * @param 'addon' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    public function withUnitPrice(int $unitPrice): self
    {
        $self = clone $this;
        $self['unitPrice'] = $unitPrice;

        return $self;
    }

    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * The amount of the line in `currency` minor units, before `proration_factor`. Like
     * `unit_price`, it includes the tax when `tax_inclusive` is true. `tax` holds the tax of
     * the line. `unit_price` is rounded, so `unit_price` times `quantity` can differ from
     * this value.
     */
    public function withLineTotal(?int $lineTotal): self
    {
        $self = clone $this;
        $self['lineTotal'] = $lineTotal;

        return $self;
    }

    /**
     * The tiers that set the line price, in the addon currency. Absent for a flat addon.
     * `unit_price` of a graduated addon is an average.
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
