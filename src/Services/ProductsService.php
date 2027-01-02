<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Clear;
use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Misc\TaxCategory;
use Dodopayments\Products\AttachCreditEntitlement;
use Dodopayments\Products\AttachProductEntitlement;
use Dodopayments\Products\LicenseKeyDuration;
use Dodopayments\Products\LocalizedPrices\PricingMode;
use Dodopayments\Products\Price\OneTimePrice;
use Dodopayments\Products\Price\RecurringPrice;
use Dodopayments\Products\Price\UsageBasedPrice;
use Dodopayments\Products\Product;
use Dodopayments\Products\ProductCreateParams\DigitalProductDelivery;
use Dodopayments\Products\ProductListResponse;
use Dodopayments\Products\ProductUpdateFilesResponse;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\ProductsContract;
use Dodopayments\Services\Products\ImagesService;
use Dodopayments\Services\Products\LocalizedPricesService;
use Dodopayments\Services\Products\ShortLinksService;
use Dodopayments\Services\Products\TranslationsService;

/**
 * @phpstan-import-type DigitalProductDeliveryShape from \Dodopayments\Products\ProductCreateParams\DigitalProductDelivery
 * @phpstan-import-type DigitalProductDeliveryShape from \Dodopayments\Products\ProductUpdateParams\DigitalProductDelivery as DigitalProductDeliveryShape1
 * @phpstan-import-type PriceShape from \Dodopayments\Products\Price
 * @phpstan-import-type AttachCreditEntitlementShape from \Dodopayments\Products\AttachCreditEntitlement
 * @phpstan-import-type AttachProductEntitlementShape from \Dodopayments\Products\AttachProductEntitlement
 * @phpstan-import-type LicenseKeyDurationShape from \Dodopayments\Products\LicenseKeyDuration
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class ProductsService implements ProductsContract
{
    /**
     * @api
     */
    public ProductsRawService $raw;

    /**
     * @api
     */
    public TranslationsService $translations;

    /**
     * @api
     */
    public ImagesService $images;

    /**
     * @api
     */
    public ShortLinksService $shortLinks;

    /**
     * @api
     */
    public LocalizedPricesService $localizedPrices;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ProductsRawService($client);
        $this->translations = new TranslationsService($client);
        $this->images = new ImagesService($client);
        $this->shortLinks = new ShortLinksService($client);
        $this->localizedPrices = new LocalizedPricesService($client);
    }

    /**
     * @api
     *
     * @param string $name Name of the product
     * @param PriceShape $price Price configuration for the product
     * @param TaxCategory|value-of<TaxCategory> $taxCategory Tax category applied to this product
     * @param list<string>|null $addons Addons available for subscription product
     * @param string|null $brandID Brand id for the product, if not provided will default to primary brand
     * @param list<AttachCreditEntitlement|AttachCreditEntitlementShape>|null $creditEntitlements Optional credit entitlements to attach (max 5)
     * @param string|null $description Optional description of the product
     * @param DigitalProductDelivery|DigitalProductDeliveryShape|null $digitalProductDelivery Choose how you would like you digital product delivered
     *
     * deprecated: use entitlements instead
     * @param list<AttachProductEntitlement|AttachProductEntitlementShape>|null $entitlements Optional entitlements to attach to this product (max 50)
     * @param string|null $licenseKeyActivationMessage Optional message displayed during license key activation
     *
     * deprecated: use entitlements instead. Ignored when a `license_key`
     * entitlement is attached via the `entitlements` field.
     * @param int|null $licenseKeyActivationsLimit The number of times the license key can be activated.
     * Must be 0 or greater
     *
     * deprecated: use entitlements instead. Ignored when a `license_key`
     * entitlement is attached via the `entitlements` field.
     * @param LicenseKeyDuration|LicenseKeyDurationShape|null $licenseKeyDuration Duration configuration for the license key.
     * Set to null if you don't want the license key to expire.
     * For subscriptions, the lifetime of the license key is tied to the subscription period
     *
     * deprecated: use entitlements instead. Ignored when a `license_key`
     * entitlement is attached via the `entitlements` field.
     * @param bool|null $licenseKeyEnabled When true, generates and sends a license key to your customer.
     * Defaults to false
     *
     * deprecated: use entitlements instead. If a `license_key` entitlement is
     * also attached via the `entitlements` field, the `license_key_*` config
     * fields below are ignored — the attached entitlement's config is the
     * source of truth.
     * @param array<string,MetadataItemShape> $metadata Additional metadata for the product
     * @param PricingMode|value-of<PricingMode>|null $pricingMode Pricing mode for localized pricing. When set, rules from
     * /products/{id}/localized-prices apply at checkout. NULL means base-only
     * (existing behavior).
     * @param string|null $receiptNote the note that the receipt email and the receipt PDF of a purchase show for this
     * product, 1 to 1000 characters, not only white space
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        OneTimePrice|array|RecurringPrice|UsageBasedPrice $price,
        TaxCategory|string $taxCategory,
        ?array $addons = null,
        ?string $brandID = null,
        ?array $creditEntitlements = null,
        ?string $description = null,
        DigitalProductDelivery|array|null $digitalProductDelivery = null,
        ?array $entitlements = null,
        ?string $licenseKeyActivationMessage = null,
        ?int $licenseKeyActivationsLimit = null,
        LicenseKeyDuration|array|null $licenseKeyDuration = null,
        ?bool $licenseKeyEnabled = null,
        ?array $metadata = null,
        PricingMode|string|null $pricingMode = null,
        ?string $receiptNote = null,
        RequestOptions|array|null $requestOptions = null,
    ): Product {
        $params = Util::removeNulls(
            [
                'name' => $name,
                'price' => $price,
                'taxCategory' => $taxCategory,
                'addons' => $addons,
                'brandID' => $brandID,
                'creditEntitlements' => $creditEntitlements,
                'description' => $description,
                'digitalProductDelivery' => $digitalProductDelivery,
                'entitlements' => $entitlements,
                'licenseKeyActivationMessage' => $licenseKeyActivationMessage,
                'licenseKeyActivationsLimit' => $licenseKeyActivationsLimit,
                'licenseKeyDuration' => $licenseKeyDuration,
                'licenseKeyEnabled' => $licenseKeyEnabled,
                'metadata' => $metadata,
                'pricingMode' => $pricingMode,
                'receiptNote' => $receiptNote,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $id Product Id
     * @param string $locale Shows the translated name, description and unit of the catalog entities in this
     * locale. The value must be a code from `GET /locales`, for example `fr`.
     * A field with no translation, an unknown code, or no code shows the base text.
     *
     * Do not send a text from a localized response back in a create or update request.
     * The base text then changes to the translated text.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        ?string $locale = null,
        RequestOptions|array|null $requestOptions = null,
    ): Product {
        $params = Util::removeNulls(['locale' => $locale]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $id Product Id
     * @param list<string>|Clear|null $addons Available Addons for subscription products
     * @param list<AttachCreditEntitlement|AttachCreditEntitlementShape>|Clear|null $creditEntitlements Credit entitlements to update (replaces all existing when present)
     * Send empty array to remove all, omit field to leave unchanged
     * @param string|Clear|null $description description of the product, optional and must be at most 1000 characters
     * @param \Dodopayments\Products\ProductUpdateParams\DigitalProductDelivery|DigitalProductDeliveryShape1|Clear|null $digitalProductDelivery Choose how you would like you digital product delivered
     *
     * deprecated: use entitlements instead
     * @param list<AttachProductEntitlement|AttachProductEntitlementShape>|Clear|null $entitlements Entitlements to attach (replaces all existing when present)
     * Send empty array to remove all, omit field to leave unchanged
     * @param string|Clear|null $imageID Product image id after its uploaded to S3
     * @param string|Clear|null $licenseKeyActivationMessage Message sent to the customer upon license key activation.
     *
     * Only applicable if `license_key_enabled` is `true`. This message contains instructions for
     * activating the license key.
     *
     * deprecated: use entitlements instead
     * @param int|Clear|null $licenseKeyActivationsLimit Limit for the number of activations for the license key.
     *
     * Only applicable if `license_key_enabled` is `true`. Represents the maximum number of times
     * the license key can be activated.
     *
     * deprecated: use entitlements instead
     * @param LicenseKeyDuration|LicenseKeyDurationShape|Clear|null $licenseKeyDuration Duration of the license key if enabled.
     *
     * Only applicable if `license_key_enabled` is `true`. Represents the duration in days for which
     * the license key is valid.
     *
     * deprecated: use entitlements instead
     * @param bool|Clear|null $licenseKeyEnabled Whether the product requires a license key.
     *
     * If `true`, additional fields related to license key (duration, activations limit, activation message)
     * become applicable.
     *
     * deprecated: use entitlements instead
     * @param Clear|array<string,MetadataItemShape>|null $metadata Additional metadata for the product
     * @param string|Clear|null $name name of the product, optional and must be at most 100 characters
     * @param PriceShape|Clear|null $price price details of the product
     * @param PricingMode|Clear|value-of<PricingMode>|null $pricingMode Update the pricing mode. Omit to leave unchanged; set to null to clear
     * (which archives all active localized rules for this product). Changing
     * to a different non-null mode also archives any rules whose mode doesn't
     * match the new mode.
     * @param string|Clear|null $receiptNote The note that the receipt email and the receipt PDF of a purchase show for this product,
     * 1 to 1000 characters, not only white space. Send `null` to remove the note. Omit the field
     * to keep the note.
     * @param TaxCategory|Clear|value-of<TaxCategory>|null $taxCategory tax category of the product
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|Clear|null $addons = null,
        string|Clear|null $brandID = null,
        array|Clear|null $creditEntitlements = null,
        string|Clear|null $description = null,
        \Dodopayments\Products\ProductUpdateParams\DigitalProductDelivery|array|Clear|null $digitalProductDelivery = null,
        array|Clear|null $entitlements = null,
        string|Clear|null $imageID = null,
        string|Clear|null $licenseKeyActivationMessage = null,
        int|Clear|null $licenseKeyActivationsLimit = null,
        LicenseKeyDuration|array|Clear|null $licenseKeyDuration = null,
        bool|Clear|null $licenseKeyEnabled = null,
        Clear|array|null $metadata = null,
        string|Clear|null $name = null,
        OneTimePrice|array|RecurringPrice|UsageBasedPrice|Clear|null $price = null,
        PricingMode|Clear|string|null $pricingMode = null,
        string|Clear|null $receiptNote = null,
        TaxCategory|Clear|string|null $taxCategory = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(
            [
                'addons' => $addons,
                'brandID' => $brandID,
                'creditEntitlements' => $creditEntitlements,
                'description' => $description,
                'digitalProductDelivery' => $digitalProductDelivery,
                'entitlements' => $entitlements,
                'imageID' => $imageID,
                'licenseKeyActivationMessage' => $licenseKeyActivationMessage,
                'licenseKeyActivationsLimit' => $licenseKeyActivationsLimit,
                'licenseKeyDuration' => $licenseKeyDuration,
                'licenseKeyEnabled' => $licenseKeyEnabled,
                'metadata' => $metadata,
                'name' => $name,
                'price' => $price,
                'pricingMode' => $pricingMode,
                'receiptNote' => $receiptNote,
                'taxCategory' => $taxCategory,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param bool $archived List archived products
     * @param string $brandID filter by Brand id
     * @param string $locale Shows the translated name, description and unit of the catalog entities in this
     * locale. The value must be a code from `GET /locales`, for example `fr`.
     * A field with no translation, an unknown code, or no code shows the base text.
     *
     * Do not send a text from a localized response back in a create or update request.
     * The base text then changes to the translated text.
     * @param int $pageNumber Page number default is 0
     * @param int $pageSize Page size default is 10 max is 100
     * @param bool $recurring Filter products by pricing type:
     * - `true`: Show only recurring pricing products (e.g. subscriptions)
     * - `false`: Show only one-time price products
     * - `null` or absent: Show both types of products
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultPageNumberPagination<ProductListResponse>
     *
     * @throws APIException
     */
    public function list(
        ?bool $archived = null,
        ?string $brandID = null,
        ?string $locale = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        ?bool $recurring = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultPageNumberPagination {
        $params = Util::removeNulls(
            [
                'archived' => $archived,
                'brandID' => $brandID,
                'locale' => $locale,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
                'recurring' => $recurring,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $id Product Id
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function archive(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->archive($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $id Product Id
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function unarchive(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->unarchive($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $id Product Id
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updateFiles(
        string $id,
        string $fileName,
        RequestOptions|array|null $requestOptions = null,
    ): ProductUpdateFilesResponse {
        $params = Util::removeNulls(['fileName' => $fileName]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->updateFiles($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
