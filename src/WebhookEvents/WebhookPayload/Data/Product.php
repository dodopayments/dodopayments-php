<?php

declare(strict_types=1);

namespace Dodopayments\WebhookEvents\WebhookPayload\Data;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\MetadataItem;
use Dodopayments\Misc\TaxCategory;
use Dodopayments\Products\CreditEntitlementMappingResponse;
use Dodopayments\Products\DigitalProductDelivery;
use Dodopayments\Products\LicenseKeyDuration;
use Dodopayments\Products\LocalizedPrices\PricingMode;
use Dodopayments\Products\Price;
use Dodopayments\Products\Price\OneTimePrice;
use Dodopayments\Products\Price\RecurringPrice;
use Dodopayments\Products\Price\UsageBasedPrice;
use Dodopayments\Products\ProductEntitlementSummary;

/**
 * @phpstan-import-type MetadataItemVariants from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type PriceVariants from \Dodopayments\Products\Price
 * @phpstan-import-type CreditEntitlementMappingResponseShape from \Dodopayments\Products\CreditEntitlementMappingResponse
 * @phpstan-import-type ProductEntitlementSummaryShape from \Dodopayments\Products\ProductEntitlementSummary
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type PriceShape from \Dodopayments\Products\Price
 * @phpstan-import-type DigitalProductDeliveryShape from \Dodopayments\Products\DigitalProductDelivery
 * @phpstan-import-type LicenseKeyDurationShape from \Dodopayments\Products\LicenseKeyDuration
 *
 * @phpstan-type ProductShape = array{
 *   brandID: string,
 *   businessID: string,
 *   createdAt: \DateTimeInterface,
 *   creditEntitlements: list<CreditEntitlementMappingResponse|CreditEntitlementMappingResponseShape>,
 *   entitlements: list<ProductEntitlementSummary|ProductEntitlementSummaryShape>,
 *   isRecurring: bool,
 *   licenseKeyEnabled: bool,
 *   metadata: array<string,MetadataItemShape>,
 *   price: PriceShape,
 *   productID: string,
 *   taxCategory: TaxCategory|value-of<TaxCategory>,
 *   updatedAt: \DateTimeInterface,
 *   addons?: list<string>|null,
 *   description?: string|null,
 *   digitalProductDelivery?: null|DigitalProductDelivery|DigitalProductDeliveryShape,
 *   image?: string|null,
 *   licenseKeyActivationMessage?: string|null,
 *   licenseKeyActivationsLimit?: int|null,
 *   licenseKeyDuration?: null|LicenseKeyDuration|LicenseKeyDurationShape,
 *   name?: string|null,
 *   pricingMode?: null|PricingMode|value-of<PricingMode>,
 *   productCollectionID?: string|null,
 *   receiptNote?: string|null,
 *   isArchived: bool,
 *   payloadType: 'Product',
 * }
 */
final class Product implements BaseModel
{
    /** @use SdkModel<ProductShape> */
    use SdkModel;

    /** @var 'Product' $payloadType */
    #[Required('payload_type')]
    public string $payloadType = 'Product';

    #[Required('brand_id')]
    public string $brandID;

    /**
     * Unique identifier for the business to which the product belongs.
     */
    #[Required('business_id')]
    public string $businessID;

    /**
     * Timestamp when the product was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Attached credit entitlements with settings.
     *
     * @var list<CreditEntitlementMappingResponse> $creditEntitlements
     */
    #[Required(
        'credit_entitlements',
        list: CreditEntitlementMappingResponse::class
    )]
    public array $creditEntitlements;

    /**
     * Attached entitlements (integration-based access grants).
     *
     * @var list<ProductEntitlementSummary> $entitlements
     */
    #[Required(list: ProductEntitlementSummary::class)]
    public array $entitlements;

    /**
     * Indicates if the product is recurring (e.g., subscriptions).
     */
    #[Required('is_recurring')]
    public bool $isRecurring;

    /**
     * @deprecated Use the dedicated entitlements API to configure license-key delivery.
     *
     * Indicates whether the product requires a license key.
     */
    #[Required('license_key_enabled')]
    public bool $licenseKeyEnabled;

    /**
     * Arbitrary key-value metadata. Values can be string, integer, number, or boolean.
     *
     * @var array<string,MetadataItemVariants> $metadata
     */
    #[Required(map: MetadataItem::class)]
    public array $metadata;

    /**
     * One-time price details.
     *
     * @var PriceVariants|array<string,mixed> $price
     */
    #[Required(union: Price::class)]
    public OneTimePrice|RecurringPrice|UsageBasedPrice|array $price;

    /**
     * Unique identifier for the product.
     */
    #[Required('product_id')]
    public string $productID;

    /**
     * Represents the different categories of taxation applicable to various products and services.
     *
     * @var value-of<TaxCategory> $taxCategory
     */
    #[Required('tax_category', enum: TaxCategory::class)]
    public string $taxCategory;

    /**
     * Timestamp when the product was last updated.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * Available Addons for subscription products.
     *
     * @var list<string>|null $addons
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $addons;

    /**
     * Description of the product, optional.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * Digital-product-delivery payload, present on grants for `digital_files`
     * entitlements. Each file carries a short-lived presigned download URL.
     */
    #[Optional('digital_product_delivery')]
    public ?DigitalProductDelivery $digitalProductDelivery;

    /**
     * URL of the product image, optional.
     */
    #[Optional(nullable: true)]
    public ?string $image;

    /**
     * @deprecated Use the dedicated entitlements API to configure license-key delivery.
     *
     * Message sent upon license key activation, if applicable.
     */
    #[Optional('license_key_activation_message', nullable: true)]
    public ?string $licenseKeyActivationMessage;

    /**
     * @deprecated Use the dedicated entitlements API to configure license-key delivery.
     *
     * Limit on the number of activations for the license key, if enabled.
     */
    #[Optional('license_key_activations_limit', nullable: true)]
    public ?int $licenseKeyActivationsLimit;

    #[Optional('license_key_duration')]
    public ?LicenseKeyDuration $licenseKeyDuration;

    /**
     * Name of the product, optional.
     */
    #[Optional(nullable: true)]
    public ?string $name;

    /** @var value-of<PricingMode>|null $pricingMode */
    #[Optional('pricing_mode', enum: PricingMode::class)]
    public ?string $pricingMode;

    /**
     * The product collection ID this product belongs to, if any.
     */
    #[Optional('product_collection_id', nullable: true)]
    public ?string $productCollectionID;

    /**
     * The note that the receipt email and the receipt PDF of a purchase show for this
     * product. `null` shows that the product has no note.
     */
    #[Optional('receipt_note', nullable: true)]
    public ?string $receiptNote;

    /**
     * `true` when the merchant archived the product.
     */
    #[Required('is_archived')]
    public bool $isArchived;

    /**
     * `new Product()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Product::with(
     *   brandID: ...,
     *   businessID: ...,
     *   createdAt: ...,
     *   creditEntitlements: ...,
     *   entitlements: ...,
     *   isRecurring: ...,
     *   licenseKeyEnabled: ...,
     *   metadata: ...,
     *   price: ...,
     *   productID: ...,
     *   taxCategory: ...,
     *   updatedAt: ...,
     *   isArchived: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Product)
     *   ->withBrandID(...)
     *   ->withBusinessID(...)
     *   ->withCreatedAt(...)
     *   ->withCreditEntitlements(...)
     *   ->withEntitlements(...)
     *   ->withIsRecurring(...)
     *   ->withLicenseKeyEnabled(...)
     *   ->withMetadata(...)
     *   ->withPrice(...)
     *   ->withProductID(...)
     *   ->withTaxCategory(...)
     *   ->withUpdatedAt(...)
     *   ->withIsArchived(...)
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
     * @param list<CreditEntitlementMappingResponse|CreditEntitlementMappingResponseShape> $creditEntitlements
     * @param list<ProductEntitlementSummary|ProductEntitlementSummaryShape> $entitlements
     * @param array<string,MetadataItemShape> $metadata
     * @param PriceShape $price
     * @param TaxCategory|value-of<TaxCategory> $taxCategory
     * @param list<string>|null $addons
     * @param DigitalProductDelivery|DigitalProductDeliveryShape|null $digitalProductDelivery
     * @param LicenseKeyDuration|LicenseKeyDurationShape|null $licenseKeyDuration
     * @param PricingMode|value-of<PricingMode>|null $pricingMode
     */
    public static function with(
        string $brandID,
        string $businessID,
        \DateTimeInterface $createdAt,
        array $creditEntitlements,
        array $entitlements,
        bool $isRecurring,
        bool $licenseKeyEnabled,
        array $metadata,
        OneTimePrice|array|RecurringPrice|UsageBasedPrice $price,
        string $productID,
        TaxCategory|string $taxCategory,
        \DateTimeInterface $updatedAt,
        bool $isArchived,
        ?array $addons = null,
        ?string $description = null,
        DigitalProductDelivery|array|null $digitalProductDelivery = null,
        ?string $image = null,
        ?string $licenseKeyActivationMessage = null,
        ?int $licenseKeyActivationsLimit = null,
        LicenseKeyDuration|array|null $licenseKeyDuration = null,
        ?string $name = null,
        PricingMode|string|null $pricingMode = null,
        ?string $productCollectionID = null,
        ?string $receiptNote = null,
    ): self {
        $self = new self;

        $self['brandID'] = $brandID;
        $self['businessID'] = $businessID;
        $self['createdAt'] = $createdAt;
        $self['creditEntitlements'] = $creditEntitlements;
        $self['entitlements'] = $entitlements;
        $self['isRecurring'] = $isRecurring;
        $self['licenseKeyEnabled'] = $licenseKeyEnabled;
        $self['metadata'] = $metadata;
        $self['price'] = $price;
        $self['productID'] = $productID;
        $self['taxCategory'] = $taxCategory;
        $self['updatedAt'] = $updatedAt;
        $self['isArchived'] = $isArchived;

        null !== $addons && $self['addons'] = $addons;
        null !== $description && $self['description'] = $description;
        null !== $digitalProductDelivery && $self['digitalProductDelivery'] = $digitalProductDelivery;
        null !== $image && $self['image'] = $image;
        null !== $licenseKeyActivationMessage && $self['licenseKeyActivationMessage'] = $licenseKeyActivationMessage;
        null !== $licenseKeyActivationsLimit && $self['licenseKeyActivationsLimit'] = $licenseKeyActivationsLimit;
        null !== $licenseKeyDuration && $self['licenseKeyDuration'] = $licenseKeyDuration;
        null !== $name && $self['name'] = $name;
        null !== $pricingMode && $self['pricingMode'] = $pricingMode;
        null !== $productCollectionID && $self['productCollectionID'] = $productCollectionID;
        null !== $receiptNote && $self['receiptNote'] = $receiptNote;

        return $self;
    }

    public function withBrandID(string $brandID): self
    {
        $self = clone $this;
        $self['brandID'] = $brandID;

        return $self;
    }

    /**
     * Unique identifier for the business to which the product belongs.
     */
    public function withBusinessID(string $businessID): self
    {
        $self = clone $this;
        $self['businessID'] = $businessID;

        return $self;
    }

    /**
     * Timestamp when the product was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Attached credit entitlements with settings.
     *
     * @param list<CreditEntitlementMappingResponse|CreditEntitlementMappingResponseShape> $creditEntitlements
     */
    public function withCreditEntitlements(array $creditEntitlements): self
    {
        $self = clone $this;
        $self['creditEntitlements'] = $creditEntitlements;

        return $self;
    }

    /**
     * Attached entitlements (integration-based access grants).
     *
     * @param list<ProductEntitlementSummary|ProductEntitlementSummaryShape> $entitlements
     */
    public function withEntitlements(array $entitlements): self
    {
        $self = clone $this;
        $self['entitlements'] = $entitlements;

        return $self;
    }

    /**
     * Indicates if the product is recurring (e.g., subscriptions).
     */
    public function withIsRecurring(bool $isRecurring): self
    {
        $self = clone $this;
        $self['isRecurring'] = $isRecurring;

        return $self;
    }

    /**
     * Indicates whether the product requires a license key.
     */
    public function withLicenseKeyEnabled(bool $licenseKeyEnabled): self
    {
        $self = clone $this;
        $self['licenseKeyEnabled'] = $licenseKeyEnabled;

        return $self;
    }

    /**
     * Arbitrary key-value metadata. Values can be string, integer, number, or boolean.
     *
     * @param array<string,MetadataItemShape> $metadata
     */
    public function withMetadata(array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * One-time price details.
     *
     * @param PriceShape $price
     */
    public function withPrice(
        OneTimePrice|array|RecurringPrice|UsageBasedPrice $price
    ): self {
        $self = clone $this;
        $self['price'] = $price;

        return $self;
    }

    /**
     * Unique identifier for the product.
     */
    public function withProductID(string $productID): self
    {
        $self = clone $this;
        $self['productID'] = $productID;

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

    /**
     * Timestamp when the product was last updated.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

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

    /**
     * Description of the product, optional.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Digital-product-delivery payload, present on grants for `digital_files`
     * entitlements. Each file carries a short-lived presigned download URL.
     *
     * @param DigitalProductDelivery|DigitalProductDeliveryShape $digitalProductDelivery
     */
    public function withDigitalProductDelivery(
        DigitalProductDelivery|array $digitalProductDelivery
    ): self {
        $self = clone $this;
        $self['digitalProductDelivery'] = $digitalProductDelivery;

        return $self;
    }

    /**
     * URL of the product image, optional.
     */
    public function withImage(?string $image): self
    {
        $self = clone $this;
        $self['image'] = $image;

        return $self;
    }

    /**
     * Message sent upon license key activation, if applicable.
     */
    public function withLicenseKeyActivationMessage(
        ?string $licenseKeyActivationMessage
    ): self {
        $self = clone $this;
        $self['licenseKeyActivationMessage'] = $licenseKeyActivationMessage;

        return $self;
    }

    /**
     * Limit on the number of activations for the license key, if enabled.
     */
    public function withLicenseKeyActivationsLimit(
        ?int $licenseKeyActivationsLimit
    ): self {
        $self = clone $this;
        $self['licenseKeyActivationsLimit'] = $licenseKeyActivationsLimit;

        return $self;
    }

    /**
     * @param LicenseKeyDuration|LicenseKeyDurationShape $licenseKeyDuration
     */
    public function withLicenseKeyDuration(
        LicenseKeyDuration|array $licenseKeyDuration
    ): self {
        $self = clone $this;
        $self['licenseKeyDuration'] = $licenseKeyDuration;

        return $self;
    }

    /**
     * Name of the product, optional.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * @param PricingMode|value-of<PricingMode> $pricingMode
     */
    public function withPricingMode(PricingMode|string $pricingMode): self
    {
        $self = clone $this;
        $self['pricingMode'] = $pricingMode;

        return $self;
    }

    /**
     * The product collection ID this product belongs to, if any.
     */
    public function withProductCollectionID(?string $productCollectionID): self
    {
        $self = clone $this;
        $self['productCollectionID'] = $productCollectionID;

        return $self;
    }

    /**
     * The note that the receipt email and the receipt PDF of a purchase show for this
     * product. `null` shows that the product has no note.
     */
    public function withReceiptNote(?string $receiptNote): self
    {
        $self = clone $this;
        $self['receiptNote'] = $receiptNote;

        return $self;
    }

    /**
     * `true` when the merchant archived the product.
     */
    public function withIsArchived(bool $isArchived): self
    {
        $self = clone $this;
        $self['isArchived'] = $isArchived;

        return $self;
    }

    /**
     * @param 'Product' $payloadType
     */
    public function withPayloadType(string $payloadType): self
    {
        $self = clone $this;
        $self['payloadType'] = $payloadType;

        return $self;
    }
}
