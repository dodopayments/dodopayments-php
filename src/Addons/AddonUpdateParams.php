<?php

declare(strict_types=1);

namespace Dodopayments\Addons;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\TaxCategory;

/**
 * @see Dodopayments\Services\AddonsService::update()
 *
 * @phpstan-import-type AddonPriceTierShape from \Dodopayments\Addons\AddonPriceTier
 *
 * @phpstan-type AddonUpdateParamsShape = array{
 *   currency?: null|Currency|value-of<Currency>,
 *   description?: string|null,
 *   imageID?: string|null,
 *   maxQuantity?: int|null,
 *   minQuantity?: int|null,
 *   name?: string|null,
 *   price?: int|null,
 *   priceTiers?: list<AddonPriceTier|AddonPriceTierShape>|null,
 *   pricingModel?: null|AddonPricingModel|value-of<AddonPricingModel>,
 *   taxCategory?: null|TaxCategory|value-of<TaxCategory>,
 *   trialBilling?: null|AddonTrialBilling|value-of<AddonTrialBilling>,
 * }
 */
final class AddonUpdateParams implements BaseModel
{
    /** @use SdkModel<AddonUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The currency of the Addon.
     *
     * @var value-of<Currency>|null $currency
     */
    #[Optional(enum: Currency::class, nullable: true)]
    public ?string $currency;

    /**
     * Description of the Addon, optional and must be at most 1000 characters.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * Addon image id after its uploaded to S3.
     * Pass `null` to remove the existing image, omit to keep it unchanged.
     */
    #[Optional('image_id', nullable: true)]
    public ?string $imageID;

    /**
     * The maximum quantity of the addon for each unit of the product.
     * Pass `null` to remove the limit, omit to keep it unchanged. Current subscriptions do not
     * change.
     */
    #[Optional('max_quantity', nullable: true)]
    public ?int $maxQuantity;

    /**
     * The minimum quantity of the addon for each unit of the product. A value of 1 or more
     * makes the addon required. Omit it to keep the current value. Current subscriptions do
     * not change.
     */
    #[Optional('min_quantity', nullable: true)]
    public ?int $minQuantity;

    /**
     * Name of the Addon, optional and must be at most 100 characters.
     */
    #[Optional(nullable: true)]
    public ?string $name;

    /**
     * The unit price of a flat addon. For the volume and graduated pricing models, the server
     * stores the first tier price.
     */
    #[Optional(nullable: true)]
    public ?int $price;

    /**
     * The tiers of a volume or a graduated addon. Omit them to keep the current tiers.
     * A change to the flat pricing model removes the tiers.
     *
     * @var list<AddonPriceTier>|null $priceTiers
     */
    #[Optional('price_tiers', list: AddonPriceTier::class, nullable: true)]
    public ?array $priceTiers;

    /**
     * The pricing model of the addon. Omit it to keep the current model. A change applies to new
     * carts and later changes, not to renewals.
     *
     * @var value-of<AddonPricingModel>|null $pricingModel
     */
    #[Optional('pricing_model', enum: AddonPricingModel::class, nullable: true)]
    public ?string $pricingModel;

    /**
     * Tax category of the Addon.
     *
     * @var value-of<TaxCategory>|null $taxCategory
     */
    #[Optional('tax_category', enum: TaxCategory::class, nullable: true)]
    public ?string $taxCategory;

    /**
     * When the addon bills in a trial of its subscription. Omit it to keep the current value.
     * A change applies to new signups and later changes, not to complete charges.
     *
     * @var value-of<AddonTrialBilling>|null $trialBilling
     */
    #[Optional('trial_billing', enum: AddonTrialBilling::class, nullable: true)]
    public ?string $trialBilling;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Currency|value-of<Currency>|null $currency
     * @param list<AddonPriceTier|AddonPriceTierShape>|null $priceTiers
     * @param AddonPricingModel|value-of<AddonPricingModel>|null $pricingModel
     * @param TaxCategory|value-of<TaxCategory>|null $taxCategory
     * @param AddonTrialBilling|value-of<AddonTrialBilling>|null $trialBilling
     */
    public static function with(
        Currency|string|null $currency = null,
        ?string $description = null,
        ?string $imageID = null,
        ?int $maxQuantity = null,
        ?int $minQuantity = null,
        ?string $name = null,
        ?int $price = null,
        ?array $priceTiers = null,
        AddonPricingModel|string|null $pricingModel = null,
        TaxCategory|string|null $taxCategory = null,
        AddonTrialBilling|string|null $trialBilling = null,
    ): self {
        $self = new self;

        null !== $currency && $self['currency'] = $currency;
        null !== $description && $self['description'] = $description;
        null !== $imageID && $self['imageID'] = $imageID;
        null !== $maxQuantity && $self['maxQuantity'] = $maxQuantity;
        null !== $minQuantity && $self['minQuantity'] = $minQuantity;
        null !== $name && $self['name'] = $name;
        null !== $price && $self['price'] = $price;
        null !== $priceTiers && $self['priceTiers'] = $priceTiers;
        null !== $pricingModel && $self['pricingModel'] = $pricingModel;
        null !== $taxCategory && $self['taxCategory'] = $taxCategory;
        null !== $trialBilling && $self['trialBilling'] = $trialBilling;

        return $self;
    }

    /**
     * The currency of the Addon.
     *
     * @param Currency|value-of<Currency>|null $currency
     */
    public function withCurrency(Currency|string|null $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }

    /**
     * Description of the Addon, optional and must be at most 1000 characters.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Addon image id after its uploaded to S3.
     * Pass `null` to remove the existing image, omit to keep it unchanged.
     */
    public function withImageID(?string $imageID): self
    {
        $self = clone $this;
        $self['imageID'] = $imageID;

        return $self;
    }

    /**
     * The maximum quantity of the addon for each unit of the product.
     * Pass `null` to remove the limit, omit to keep it unchanged. Current subscriptions do not
     * change.
     */
    public function withMaxQuantity(?int $maxQuantity): self
    {
        $self = clone $this;
        $self['maxQuantity'] = $maxQuantity;

        return $self;
    }

    /**
     * The minimum quantity of the addon for each unit of the product. A value of 1 or more
     * makes the addon required. Omit it to keep the current value. Current subscriptions do
     * not change.
     */
    public function withMinQuantity(?int $minQuantity): self
    {
        $self = clone $this;
        $self['minQuantity'] = $minQuantity;

        return $self;
    }

    /**
     * Name of the Addon, optional and must be at most 100 characters.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * The unit price of a flat addon. For the volume and graduated pricing models, the server
     * stores the first tier price.
     */
    public function withPrice(?int $price): self
    {
        $self = clone $this;
        $self['price'] = $price;

        return $self;
    }

    /**
     * The tiers of a volume or a graduated addon. Omit them to keep the current tiers.
     * A change to the flat pricing model removes the tiers.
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
     * The pricing model of the addon. Omit it to keep the current model. A change applies to new
     * carts and later changes, not to renewals.
     *
     * @param AddonPricingModel|value-of<AddonPricingModel>|null $pricingModel
     */
    public function withPricingModel(
        AddonPricingModel|string|null $pricingModel
    ): self {
        $self = clone $this;
        $self['pricingModel'] = $pricingModel;

        return $self;
    }

    /**
     * Tax category of the Addon.
     *
     * @param TaxCategory|value-of<TaxCategory>|null $taxCategory
     */
    public function withTaxCategory(TaxCategory|string|null $taxCategory): self
    {
        $self = clone $this;
        $self['taxCategory'] = $taxCategory;

        return $self;
    }

    /**
     * When the addon bills in a trial of its subscription. Omit it to keep the current value.
     * A change applies to new signups and later changes, not to complete charges.
     *
     * @param AddonTrialBilling|value-of<AddonTrialBilling>|null $trialBilling
     */
    public function withTrialBilling(
        AddonTrialBilling|string|null $trialBilling
    ): self {
        $self = clone $this;
        $self['trialBilling'] = $trialBilling;

        return $self;
    }
}
