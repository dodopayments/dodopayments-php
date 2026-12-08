<?php

declare(strict_types=1);

namespace Dodopayments\Addons;

use Dodopayments\Addons\PriceBreakdown\Tier;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\Currency;

/**
 * The tiers that set the price of a Volume or Graduated line, with the quantity and the
 * amount of each tier.
 *
 * @phpstan-import-type TierShape from \Dodopayments\Addons\PriceBreakdown\Tier
 *
 * @phpstan-type PriceBreakdownShape = array{
 *   currency: Currency|value-of<Currency>,
 *   model: AddonPricingModel|value-of<AddonPricingModel>,
 *   tiers: list<Tier|TierShape>,
 * }
 */
final class PriceBreakdown implements BaseModel
{
    /** @use SdkModel<PriceBreakdownShape> */
    use SdkModel;

    /**
     * The currency of the tier prices and amounts: the add-on currency.
     *
     * @var value-of<Currency> $currency
     */
    #[Required(enum: Currency::class)]
    public string $currency;

    /**
     * The pricing model of the line. It is `volume` or `graduated`.
     *
     * @var value-of<AddonPricingModel> $model
     */
    #[Required(enum: AddonPricingModel::class)]
    public string $model;

    /**
     * All the tiers of the add-on when the price was calculated, in the order of `min`.
     *
     * @var list<Tier> $tiers
     */
    #[Required(list: Tier::class)]
    public array $tiers;

    /**
     * `new PriceBreakdown()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * PriceBreakdown::with(currency: ..., model: ..., tiers: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new PriceBreakdown)->withCurrency(...)->withModel(...)->withTiers(...)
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
     * @param AddonPricingModel|value-of<AddonPricingModel> $model
     * @param list<Tier|TierShape> $tiers
     */
    public static function with(
        Currency|string $currency,
        AddonPricingModel|string $model,
        array $tiers
    ): self {
        $self = new self;

        $self['currency'] = $currency;
        $self['model'] = $model;
        $self['tiers'] = $tiers;

        return $self;
    }

    /**
     * The currency of the tier prices and amounts: the add-on currency.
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
     * The pricing model of the line. It is `volume` or `graduated`.
     *
     * @param AddonPricingModel|value-of<AddonPricingModel> $model
     */
    public function withModel(AddonPricingModel|string $model): self
    {
        $self = clone $this;
        $self['model'] = $model;

        return $self;
    }

    /**
     * All the tiers of the add-on when the price was calculated, in the order of `min`.
     *
     * @param list<Tier|TierShape> $tiers
     */
    public function withTiers(array $tiers): self
    {
        $self = clone $this;
        $self['tiers'] = $tiers;

        return $self;
    }
}
