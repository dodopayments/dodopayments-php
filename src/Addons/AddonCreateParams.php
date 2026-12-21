<?php

declare(strict_types=1);

namespace Dodopayments\Addons;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\TaxCategory;

/**
 * @see Dodopayments\Services\AddonsService::create()
 *
 * @phpstan-import-type AddonPriceTierShape from \Dodopayments\Addons\AddonPriceTier
 *
 * @phpstan-type AddonCreateParamsShape = array{
 *   currency: Currency|value-of<Currency>,
 *   name: string,
 *   taxCategory: TaxCategory|value-of<TaxCategory>,
 *   description?: string|null,
 *   maxQuantity?: int|null,
 *   minQuantity?: int|null,
 *   price?: int|null,
 *   priceTiers?: list<AddonPriceTier|AddonPriceTierShape>|null,
 *   pricingModel?: null|AddonPricingModel|value-of<AddonPricingModel>,
 *   trialBilling?: null|AddonTrialBilling|value-of<AddonTrialBilling>,
 * }
 */
final class AddonCreateParams implements BaseModel
{
    /** @use SdkModel<AddonCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The currency of the Addon.
     *
     * @var value-of<Currency> $currency
     */
    #[Required(enum: Currency::class)]
    public string $currency;

    /**
     * Name of the Addon.
     */
    #[Required]
    public string $name;

    /**
     * Tax category applied to this Addon.
     *
     * @var value-of<TaxCategory> $taxCategory
     */
    #[Required('tax_category', enum: TaxCategory::class)]
    public string $taxCategory;

    /**
     * Optional description of the Addon.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * The maximum quantity of the addon for each unit of the product. It must be equal to or
     * more than `min_quantity`, and 1 or more. Omit it for no limit.
     */
    #[Optional('max_quantity', nullable: true)]
    public ?int $maxQuantity;

    /**
     * The minimum quantity of the addon for each unit of the product. A value of 1 or more
     * makes the addon required. The default is 0.
     */
    #[Optional('min_quantity')]
    public ?int $minQuantity;

    /**
     * The unit price of a flat addon. It is necessary for the flat pricing model. For the volume
     * and graduated pricing models, the server stores the first tier price.
     */
    #[Optional(nullable: true)]
    public ?int $price;

    /**
     * The tiers of a volume or a graduated addon: 2 to 20 tiers. The first tier starts
     * at 1. Each next tier starts at the max of the previous tier plus 1. Only the last
     * tier has a null max. A volume tier needs a unit_price of 1 or more. A graduated
     * tier can have a unit_price of 0, but not all tiers.
     *
     * @var list<AddonPriceTier>|null $priceTiers
     */
    #[Optional('price_tiers', list: AddonPriceTier::class, nullable: true)]
    public ?array $priceTiers;

    /**
     * The pricing model of the addon. The default is `flat`.
     *
     * @var value-of<AddonPricingModel>|null $pricingModel
     */
    #[Optional('pricing_model', enum: AddonPricingModel::class)]
    public ?string $pricingModel;

    /**
     * When the addon bills in a trial of its subscription. `at_trial_end` (the default) bills it
     * with the plan at the trial end. `upfront` charges it at signup and at each change in the
     * trial, for the time until the trial end.
     *
     * @var value-of<AddonTrialBilling>|null $trialBilling
     */
    #[Optional('trial_billing', enum: AddonTrialBilling::class)]
    public ?string $trialBilling;

    /**
     * `new AddonCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AddonCreateParams::with(currency: ..., name: ..., taxCategory: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AddonCreateParams)->withCurrency(...)->withName(...)->withTaxCategory(...)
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
     * @param TaxCategory|value-of<TaxCategory> $taxCategory
     * @param list<AddonPriceTier|AddonPriceTierShape>|null $priceTiers
     * @param AddonPricingModel|value-of<AddonPricingModel>|null $pricingModel
     * @param AddonTrialBilling|value-of<AddonTrialBilling>|null $trialBilling
     */
    public static function with(
        Currency|string $currency,
        string $name,
        TaxCategory|string $taxCategory,
        ?string $description = null,
        ?int $maxQuantity = null,
        ?int $minQuantity = null,
        ?int $price = null,
        ?array $priceTiers = null,
        AddonPricingModel|string|null $pricingModel = null,
        AddonTrialBilling|string|null $trialBilling = null,
    ): self {
        $self = new self;

        $self['currency'] = $currency;
        $self['name'] = $name;
        $self['taxCategory'] = $taxCategory;

        null !== $description && $self['description'] = $description;
        null !== $maxQuantity && $self['maxQuantity'] = $maxQuantity;
        null !== $minQuantity && $self['minQuantity'] = $minQuantity;
        null !== $price && $self['price'] = $price;
        null !== $priceTiers && $self['priceTiers'] = $priceTiers;
        null !== $pricingModel && $self['pricingModel'] = $pricingModel;
        null !== $trialBilling && $self['trialBilling'] = $trialBilling;

        return $self;
    }

    /**
     * The currency of the Addon.
     *
     * @param Currency|value-of<Currency> $currency
     */
    public function withCurrency(Currency|string $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }

    /**
     * Name of the Addon.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Tax category applied to this Addon.
     *
     * @param TaxCategory|value-of<TaxCategory> $taxCategory
     */
    public function withTaxCategory(TaxCategory|string $taxCategory): self
    {
        $self = clone $this;
        $self['taxCategory'] = $taxCategory;

        return $self;
    }

    /**
     * Optional description of the Addon.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * The maximum quantity of the addon for each unit of the product. It must be equal to or
     * more than `min_quantity`, and 1 or more. Omit it for no limit.
     */
    public function withMaxQuantity(?int $maxQuantity): self
    {
        $self = clone $this;
        $self['maxQuantity'] = $maxQuantity;

        return $self;
    }

    /**
     * The minimum quantity of the addon for each unit of the product. A value of 1 or more
     * makes the addon required. The default is 0.
     */
    public function withMinQuantity(int $minQuantity): self
    {
        $self = clone $this;
        $self['minQuantity'] = $minQuantity;

        return $self;
    }

    /**
     * The unit price of a flat addon. It is necessary for the flat pricing model. For the volume
     * and graduated pricing models, the server stores the first tier price.
     */
    public function withPrice(?int $price): self
    {
        $self = clone $this;
        $self['price'] = $price;

        return $self;
    }

    /**
     * The tiers of a volume or a graduated addon: 2 to 20 tiers. The first tier starts
     * at 1. Each next tier starts at the max of the previous tier plus 1. Only the last
     * tier has a null max. A volume tier needs a unit_price of 1 or more. A graduated
     * tier can have a unit_price of 0, but not all tiers.
     *
     * @param list<AddonPriceTier|AddonPriceTierShape>|null $priceTiers
     */
    public function withPriceTiers(?array $priceTiers): self
    {
        $self = clone $this;
        $self['priceTiers'] = $priceTiers;

        return $self;
    }

    /**
     * The pricing model of the addon. The default is `flat`.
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

    /**
     * When the addon bills in a trial of its subscription. `at_trial_end` (the default) bills it
     * with the plan at the trial end. `upfront` charges it at signup and at each change in the
     * trial, for the time until the trial end.
     *
     * @param AddonTrialBilling|value-of<AddonTrialBilling> $trialBilling
     */
    public function withTrialBilling(
        AddonTrialBilling|string $trialBilling
    ): self {
        $self = clone $this;
        $self['trialBilling'] = $trialBilling;

        return $self;
    }
}
