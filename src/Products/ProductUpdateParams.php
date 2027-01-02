<?php

declare(strict_types=1);

namespace Dodopayments\Products;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\MetadataItem;
use Dodopayments\Misc\TaxCategory;
use Dodopayments\Products\LocalizedPrices\PricingMode;
use Dodopayments\Products\Price\OneTimePrice;
use Dodopayments\Products\Price\RecurringPrice;
use Dodopayments\Products\Price\UsageBasedPrice;
use Dodopayments\Products\ProductUpdateParams\DigitalProductDelivery;

/**
 * @see Dodopayments\Services\ProductsService::update()
 *
 * @phpstan-import-type MetadataItemVariants from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type PriceVariants from \Dodopayments\Products\Price
 * @phpstan-import-type AttachCreditEntitlementShape from \Dodopayments\Products\AttachCreditEntitlement
 * @phpstan-import-type DigitalProductDeliveryShape from \Dodopayments\Products\ProductUpdateParams\DigitalProductDelivery
 * @phpstan-import-type AttachProductEntitlementShape from \Dodopayments\Products\AttachProductEntitlement
 * @phpstan-import-type LicenseKeyDurationShape from \Dodopayments\Products\LicenseKeyDuration
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type PriceShape from \Dodopayments\Products\Price
 *
 * @phpstan-type ProductUpdateParamsShape = array{
 *   addons?: list<string>|null,
 *   brandID?: string|null,
 *   creditEntitlements?: list<AttachCreditEntitlement|AttachCreditEntitlementShape>|null,
 *   description?: string|null,
 *   digitalProductDelivery?: null|\Dodopayments\Products\ProductUpdateParams\DigitalProductDelivery|DigitalProductDeliveryShape,
 *   entitlements?: list<AttachProductEntitlement|AttachProductEntitlementShape>|null,
 *   imageID?: string|null,
 *   licenseKeyActivationMessage?: string|null,
 *   licenseKeyActivationsLimit?: int|null,
 *   licenseKeyDuration?: null|LicenseKeyDuration|LicenseKeyDurationShape,
 *   licenseKeyEnabled?: bool|null,
 *   metadata?: array<string,MetadataItemShape>|null,
 *   name?: string|null,
 *   price?: PriceShape|null,
 *   pricingMode?: null|PricingMode|value-of<PricingMode>,
 *   receiptNote?: string|null,
 *   taxCategory?: null|TaxCategory|value-of<TaxCategory>,
 * }
 */
final class ProductUpdateParams implements BaseModel
{
    /** @use SdkModel<ProductUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Available Addons for subscription products.
     *
     * @var list<string>|null $addons
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $addons;

    #[Optional('brand_id', nullable: true)]
    public ?string $brandID;

    /**
     * Credit entitlements to update (replaces all existing when present)
     * Send empty array to remove all, omit field to leave unchanged.
     *
     * @var list<AttachCreditEntitlement>|null $creditEntitlements
     */
    #[Optional(
        'credit_entitlements',
        list: AttachCreditEntitlement::class,
        nullable: true
    )]
    public ?array $creditEntitlements;

    /**
     * Description of the product, optional and must be at most 1000 characters.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * Choose how you would like you digital product delivered.
     *
     * deprecated: use entitlements instead
     */
    #[Optional('digital_product_delivery', nullable: true)]
    public ?DigitalProductDelivery $digitalProductDelivery;

    /**
     * Entitlements to attach (replaces all existing when present)
     * Send empty array to remove all, omit field to leave unchanged.
     *
     * @var list<AttachProductEntitlement>|null $entitlements
     */
    #[Optional(list: AttachProductEntitlement::class, nullable: true)]
    public ?array $entitlements;

    /**
     * Product image id after its uploaded to S3.
     */
    #[Optional('image_id', nullable: true)]
    public ?string $imageID;

    /**
     * @deprecated Use the dedicated entitlements API to configure license-key delivery.
     *
     * Message sent to the customer upon license key activation.
     *
     * Only applicable if `license_key_enabled` is `true`. This message contains instructions for
     * activating the license key.
     *
     * deprecated: use entitlements instead
     */
    #[Optional('license_key_activation_message', nullable: true)]
    public ?string $licenseKeyActivationMessage;

    /**
     * @deprecated Use the dedicated entitlements API to configure license-key delivery.
     *
     * Limit for the number of activations for the license key.
     *
     * Only applicable if `license_key_enabled` is `true`. Represents the maximum number of times
     * the license key can be activated.
     *
     * deprecated: use entitlements instead
     */
    #[Optional('license_key_activations_limit', nullable: true)]
    public ?int $licenseKeyActivationsLimit;

    /**
     * Duration of the license key if enabled.
     *
     * Only applicable if `license_key_enabled` is `true`. Represents the duration in days for which
     * the license key is valid.
     *
     * deprecated: use entitlements instead
     */
    #[Optional('license_key_duration', nullable: true)]
    public ?LicenseKeyDuration $licenseKeyDuration;

    /**
     * @deprecated Use the dedicated entitlements API to configure license-key delivery.
     *
     * Whether the product requires a license key.
     *
     * If `true`, additional fields related to license key (duration, activations limit, activation message)
     * become applicable.
     *
     * deprecated: use entitlements instead
     */
    #[Optional('license_key_enabled', nullable: true)]
    public ?bool $licenseKeyEnabled;

    /**
     * Additional metadata for the product.
     *
     * @var array<string,MetadataItemVariants>|null $metadata
     */
    #[Optional(map: MetadataItem::class, nullable: true)]
    public ?array $metadata;

    /**
     * Name of the product, optional and must be at most 100 characters.
     */
    #[Optional(nullable: true)]
    public ?string $name;

    /**
     * Price details of the product.
     *
     * @var PriceVariants|array<string,mixed>|null $price
     */
    #[Optional(union: Price::class, nullable: true)]
    public OneTimePrice|RecurringPrice|UsageBasedPrice|array|null $price;

    /**
     * Update the pricing mode. Omit to leave unchanged; set to null to clear
     * (which archives all active localized rules for this product). Changing
     * to a different non-null mode also archives any rules whose mode doesn't
     * match the new mode.
     *
     * @var value-of<PricingMode>|null $pricingMode
     */
    #[Optional('pricing_mode', enum: PricingMode::class, nullable: true)]
    public ?string $pricingMode;

    /**
     * The note that the receipt email and the receipt PDF of a purchase show for this product,
     * 1 to 1000 characters, not only white space. Send `null` to remove the note. Omit the field
     * to keep the note.
     */
    #[Optional('receipt_note', nullable: true)]
    public ?string $receiptNote;

    /**
     * Tax category of the product.
     *
     * @var value-of<TaxCategory>|null $taxCategory
     */
    #[Optional('tax_category', enum: TaxCategory::class, nullable: true)]
    public ?string $taxCategory;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $addons
     * @param list<AttachCreditEntitlement|AttachCreditEntitlementShape>|null $creditEntitlements
     * @param DigitalProductDelivery|DigitalProductDeliveryShape|null $digitalProductDelivery
     * @param list<AttachProductEntitlement|AttachProductEntitlementShape>|null $entitlements
     * @param LicenseKeyDuration|LicenseKeyDurationShape|null $licenseKeyDuration
     * @param array<string,MetadataItemShape>|null $metadata
     * @param PriceShape|null $price
     * @param PricingMode|value-of<PricingMode>|null $pricingMode
     * @param TaxCategory|value-of<TaxCategory>|null $taxCategory
     */
    public static function with(
        ?array $addons = null,
        ?string $brandID = null,
        ?array $creditEntitlements = null,
        ?string $description = null,
        DigitalProductDelivery|array|null $digitalProductDelivery = null,
        ?array $entitlements = null,
        ?string $imageID = null,
        ?string $licenseKeyActivationMessage = null,
        ?int $licenseKeyActivationsLimit = null,
        LicenseKeyDuration|array|null $licenseKeyDuration = null,
        ?bool $licenseKeyEnabled = null,
        ?array $metadata = null,
        ?string $name = null,
        OneTimePrice|array|RecurringPrice|UsageBasedPrice|null $price = null,
        PricingMode|string|null $pricingMode = null,
        ?string $receiptNote = null,
        TaxCategory|string|null $taxCategory = null,
    ): self {
        $self = new self;

        null !== $addons && $self['addons'] = $addons;
        null !== $brandID && $self['brandID'] = $brandID;
        null !== $creditEntitlements && $self['creditEntitlements'] = $creditEntitlements;
        null !== $description && $self['description'] = $description;
        null !== $digitalProductDelivery && $self['digitalProductDelivery'] = $digitalProductDelivery;
        null !== $entitlements && $self['entitlements'] = $entitlements;
        null !== $imageID && $self['imageID'] = $imageID;
        null !== $licenseKeyActivationMessage && $self['licenseKeyActivationMessage'] = $licenseKeyActivationMessage;
        null !== $licenseKeyActivationsLimit && $self['licenseKeyActivationsLimit'] = $licenseKeyActivationsLimit;
        null !== $licenseKeyDuration && $self['licenseKeyDuration'] = $licenseKeyDuration;
        null !== $licenseKeyEnabled && $self['licenseKeyEnabled'] = $licenseKeyEnabled;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $name && $self['name'] = $name;
        null !== $price && $self['price'] = $price;
        null !== $pricingMode && $self['pricingMode'] = $pricingMode;
        null !== $receiptNote && $self['receiptNote'] = $receiptNote;
        null !== $taxCategory && $self['taxCategory'] = $taxCategory;

        return $self;
    }

    /**
     * Available Addons for subscription products.
     *
     * @param list<string>|null $addons
     */
    public function withAddons(?array $addons): self
    {
        $self = clone $this;
        $self['addons'] = $addons;

        return $self;
    }

    public function withBrandID(?string $brandID): self
    {
        $self = clone $this;
        $self['brandID'] = $brandID;

        return $self;
    }

    /**
     * Credit entitlements to update (replaces all existing when present)
     * Send empty array to remove all, omit field to leave unchanged.
     *
     * @param list<AttachCreditEntitlement|AttachCreditEntitlementShape>|null $creditEntitlements
     */
    public function withCreditEntitlements(?array $creditEntitlements): self
    {
        $self = clone $this;
        $self['creditEntitlements'] = $creditEntitlements;

        return $self;
    }

    /**
     * Description of the product, optional and must be at most 1000 characters.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Choose how you would like you digital product delivered.
     *
     * deprecated: use entitlements instead
     *
     * @param DigitalProductDelivery|DigitalProductDeliveryShape|null $digitalProductDelivery
     */
    public function withDigitalProductDelivery(
        DigitalProductDelivery|array|null $digitalProductDelivery,
    ): self {
        $self = clone $this;
        $self['digitalProductDelivery'] = $digitalProductDelivery;

        return $self;
    }

    /**
     * Entitlements to attach (replaces all existing when present)
     * Send empty array to remove all, omit field to leave unchanged.
     *
     * @param list<AttachProductEntitlement|AttachProductEntitlementShape>|null $entitlements
     */
    public function withEntitlements(?array $entitlements): self
    {
        $self = clone $this;
        $self['entitlements'] = $entitlements;

        return $self;
    }

    /**
     * Product image id after its uploaded to S3.
     */
    public function withImageID(?string $imageID): self
    {
        $self = clone $this;
        $self['imageID'] = $imageID;

        return $self;
    }

    /**
     * Message sent to the customer upon license key activation.
     *
     * Only applicable if `license_key_enabled` is `true`. This message contains instructions for
     * activating the license key.
     *
     * deprecated: use entitlements instead
     */
    public function withLicenseKeyActivationMessage(
        ?string $licenseKeyActivationMessage
    ): self {
        $self = clone $this;
        $self['licenseKeyActivationMessage'] = $licenseKeyActivationMessage;

        return $self;
    }

    /**
     * Limit for the number of activations for the license key.
     *
     * Only applicable if `license_key_enabled` is `true`. Represents the maximum number of times
     * the license key can be activated.
     *
     * deprecated: use entitlements instead
     */
    public function withLicenseKeyActivationsLimit(
        ?int $licenseKeyActivationsLimit
    ): self {
        $self = clone $this;
        $self['licenseKeyActivationsLimit'] = $licenseKeyActivationsLimit;

        return $self;
    }

    /**
     * Duration of the license key if enabled.
     *
     * Only applicable if `license_key_enabled` is `true`. Represents the duration in days for which
     * the license key is valid.
     *
     * deprecated: use entitlements instead
     *
     * @param LicenseKeyDuration|LicenseKeyDurationShape|null $licenseKeyDuration
     */
    public function withLicenseKeyDuration(
        LicenseKeyDuration|array|null $licenseKeyDuration
    ): self {
        $self = clone $this;
        $self['licenseKeyDuration'] = $licenseKeyDuration;

        return $self;
    }

    /**
     * Whether the product requires a license key.
     *
     * If `true`, additional fields related to license key (duration, activations limit, activation message)
     * become applicable.
     *
     * deprecated: use entitlements instead
     */
    public function withLicenseKeyEnabled(?bool $licenseKeyEnabled): self
    {
        $self = clone $this;
        $self['licenseKeyEnabled'] = $licenseKeyEnabled;

        return $self;
    }

    /**
     * Additional metadata for the product.
     *
     * @param array<string,MetadataItemShape>|null $metadata
     */
    public function withMetadata(?array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * Name of the product, optional and must be at most 100 characters.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Price details of the product.
     *
     * @param PriceShape|null $price
     */
    public function withPrice(
        OneTimePrice|array|RecurringPrice|UsageBasedPrice|null $price
    ): self {
        $self = clone $this;
        $self['price'] = $price;

        return $self;
    }

    /**
     * Update the pricing mode. Omit to leave unchanged; set to null to clear
     * (which archives all active localized rules for this product). Changing
     * to a different non-null mode also archives any rules whose mode doesn't
     * match the new mode.
     *
     * @param PricingMode|value-of<PricingMode>|null $pricingMode
     */
    public function withPricingMode(PricingMode|string|null $pricingMode): self
    {
        $self = clone $this;
        $self['pricingMode'] = $pricingMode;

        return $self;
    }

    /**
     * The note that the receipt email and the receipt PDF of a purchase show for this product,
     * 1 to 1000 characters, not only white space. Send `null` to remove the note. Omit the field
     * to keep the note.
     */
    public function withReceiptNote(?string $receiptNote): self
    {
        $self = clone $this;
        $self['receiptNote'] = $receiptNote;

        return $self;
    }

    /**
     * Tax category of the product.
     *
     * @param TaxCategory|value-of<TaxCategory>|null $taxCategory
     */
    public function withTaxCategory(TaxCategory|string|null $taxCategory): self
    {
        $self = clone $this;
        $self['taxCategory'] = $taxCategory;

        return $self;
    }
}
