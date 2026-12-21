<?php

declare(strict_types=1);

namespace Dodopayments\Addons;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\TaxCategory;

/**
 * @phpstan-import-type AddonPriceTierShape from \Dodopayments\Addons\AddonPriceTier
 *
 * @phpstan-type AddonResponseShape = array{
 *   id: string,
 *   businessID: string,
 *   createdAt: \DateTimeInterface,
 *   currency: Currency|value-of<Currency>,
 *   minQuantity: int,
 *   name: string,
 *   price: int,
 *   pricingModel: AddonPricingModel|value-of<AddonPricingModel>,
 *   taxCategory: TaxCategory|value-of<TaxCategory>,
 *   trialBilling: AddonTrialBilling|value-of<AddonTrialBilling>,
 *   updatedAt: \DateTimeInterface,
 *   description?: string|null,
 *   image?: string|null,
 *   maxQuantity?: int|null,
 *   priceTiers?: list<AddonPriceTier|AddonPriceTierShape>|null,
 * }
 */
final class AddonResponse implements BaseModel
{
    /** @use SdkModel<AddonResponseShape> */
    use SdkModel;

    /**
     * id of the Addon.
     */
    #[Required]
    public string $id;

    /**
     * Unique identifier for the business to which the addon belongs.
     */
    #[Required('business_id')]
    public string $businessID;

    /**
     * Created time.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Currency of the Addon.
     *
     * @var value-of<Currency> $currency
     */
    #[Required(enum: Currency::class)]
    public string $currency;

    /**
     * The minimum quantity of the addon for each unit of the product. A value of 1 or more
     * makes the addon required.
     */
    #[Required('min_quantity')]
    public int $minQuantity;

    /**
     * Name of the Addon.
     */
    #[Required]
    public string $name;

    /**
     * The unit price of a flat addon. For the volume and graduated pricing models, the first
     * tier price.
     */
    #[Required]
    public int $price;

    /**
     * The pricing model of the addon.
     *
     * @var value-of<AddonPricingModel> $pricingModel
     */
    #[Required('pricing_model', enum: AddonPricingModel::class)]
    public string $pricingModel;

    /**
     * Tax category applied to this Addon.
     *
     * @var value-of<TaxCategory> $taxCategory
     */
    #[Required('tax_category', enum: TaxCategory::class)]
    public string $taxCategory;

    /**
     * When the addon bills in a trial of its subscription.
     *
     * @var value-of<AddonTrialBilling> $trialBilling
     */
    #[Required('trial_billing', enum: AddonTrialBilling::class)]
    public string $trialBilling;

    /**
     * Updated time.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * Optional description of the Addon.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * Image of the Addon.
     */
    #[Optional(nullable: true)]
    public ?string $image;

    /**
     * The maximum quantity of the addon for each unit of the product. Null means no limit.
     */
    #[Optional('max_quantity', nullable: true)]
    public ?int $maxQuantity;

    /**
     * The tiers of a volume or a graduated addon. Absent for a flat addon.
     *
     * @var list<AddonPriceTier>|null $priceTiers
     */
    #[Optional('price_tiers', list: AddonPriceTier::class, nullable: true)]
    public ?array $priceTiers;

    /**
     * `new AddonResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AddonResponse::with(
     *   id: ...,
     *   businessID: ...,
     *   createdAt: ...,
     *   currency: ...,
     *   minQuantity: ...,
     *   name: ...,
     *   price: ...,
     *   pricingModel: ...,
     *   taxCategory: ...,
     *   trialBilling: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AddonResponse)
     *   ->withID(...)
     *   ->withBusinessID(...)
     *   ->withCreatedAt(...)
     *   ->withCurrency(...)
     *   ->withMinQuantity(...)
     *   ->withName(...)
     *   ->withPrice(...)
     *   ->withPricingModel(...)
     *   ->withTaxCategory(...)
     *   ->withTrialBilling(...)
     *   ->withUpdatedAt(...)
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
     * @param AddonTrialBilling|value-of<AddonTrialBilling> $trialBilling
     * @param list<AddonPriceTier|AddonPriceTierShape>|null $priceTiers
     */
    public static function with(
        string $id,
        string $businessID,
        \DateTimeInterface $createdAt,
        Currency|string $currency,
        int $minQuantity,
        string $name,
        int $price,
        AddonPricingModel|string $pricingModel,
        TaxCategory|string $taxCategory,
        AddonTrialBilling|string $trialBilling,
        \DateTimeInterface $updatedAt,
        ?string $description = null,
        ?string $image = null,
        ?int $maxQuantity = null,
        ?array $priceTiers = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['businessID'] = $businessID;
        $self['createdAt'] = $createdAt;
        $self['currency'] = $currency;
        $self['minQuantity'] = $minQuantity;
        $self['name'] = $name;
        $self['price'] = $price;
        $self['pricingModel'] = $pricingModel;
        $self['taxCategory'] = $taxCategory;
        $self['trialBilling'] = $trialBilling;
        $self['updatedAt'] = $updatedAt;

        null !== $description && $self['description'] = $description;
        null !== $image && $self['image'] = $image;
        null !== $maxQuantity && $self['maxQuantity'] = $maxQuantity;
        null !== $priceTiers && $self['priceTiers'] = $priceTiers;

        return $self;
    }

    /**
     * id of the Addon.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Unique identifier for the business to which the addon belongs.
     */
    public function withBusinessID(string $businessID): self
    {
        $self = clone $this;
        $self['businessID'] = $businessID;

        return $self;
    }

    /**
     * Created time.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Currency of the Addon.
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
     * The minimum quantity of the addon for each unit of the product. A value of 1 or more
     * makes the addon required.
     */
    public function withMinQuantity(int $minQuantity): self
    {
        $self = clone $this;
        $self['minQuantity'] = $minQuantity;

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
     * The unit price of a flat addon. For the volume and graduated pricing models, the first
     * tier price.
     */
    public function withPrice(int $price): self
    {
        $self = clone $this;
        $self['price'] = $price;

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
     * When the addon bills in a trial of its subscription.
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

    /**
     * Updated time.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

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
     * Image of the Addon.
     */
    public function withImage(?string $image): self
    {
        $self = clone $this;
        $self['image'] = $image;

        return $self;
    }

    /**
     * The maximum quantity of the addon for each unit of the product. Null means no limit.
     */
    public function withMaxQuantity(?int $maxQuantity): self
    {
        $self = clone $this;
        $self['maxQuantity'] = $maxQuantity;

        return $self;
    }

    /**
     * The tiers of a volume or a graduated addon. Absent for a flat addon.
     *
     * @param list<AddonPriceTier|AddonPriceTierShape>|null $priceTiers
     */
    public function withPriceTiers(?array $priceTiers): self
    {
        $self = clone $this;
        $self['priceTiers'] = $priceTiers;

        return $self;
    }
}
