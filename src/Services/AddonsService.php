<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Addons\AddonPriceTier;
use Dodopayments\Addons\AddonPricingModel;
use Dodopayments\Addons\AddonResponse;
use Dodopayments\Addons\AddonTrialBilling;
use Dodopayments\Addons\AddonUpdateImagesResponse;
use Dodopayments\Clear;
use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\TaxCategory;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\AddonsContract;
use Dodopayments\Services\Addons\TranslationsService;

/**
 * @phpstan-import-type AddonPriceTierShape from \Dodopayments\Addons\AddonPriceTier
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class AddonsService implements AddonsContract
{
    /**
     * @api
     */
    public AddonsRawService $raw;

    /**
     * @api
     */
    public TranslationsService $translations;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new AddonsRawService($client);
        $this->translations = new TranslationsService($client);
    }

    /**
     * @api
     *
     * @param Currency|value-of<Currency> $currency The currency of the Addon
     * @param string $name Name of the Addon
     * @param TaxCategory|value-of<TaxCategory> $taxCategory Tax category applied to this Addon
     * @param string|null $description Optional description of the Addon
     * @param int|null $maxQuantity The maximum quantity of the addon for each unit of the product. It must be equal to or
     * more than `min_quantity`, and 1 or more. Omit it for no limit.
     * @param int $minQuantity The minimum quantity of the addon for each unit of the product. A value of 1 or more
     * makes the addon required. The default is 0.
     * @param int|null $price The unit price of a flat addon. It is necessary for the flat pricing model. For the volume
     * and graduated pricing models, the server stores the first tier price.
     * @param list<AddonPriceTier|AddonPriceTierShape>|null $priceTiers The tiers of a volume or a graduated addon: 2 to 20 tiers. The first tier starts
     * at 1. Each next tier starts at the max of the previous tier plus 1. Only the last
     * tier has a null max. A volume tier needs a unit_price of 1 or more. A graduated
     * tier can have a unit_price of 0, but not all tiers.
     * @param AddonPricingModel|value-of<AddonPricingModel> $pricingModel The pricing model of the addon. The default is `flat`.
     * @param AddonTrialBilling|value-of<AddonTrialBilling> $trialBilling When the addon bills in a trial of its subscription. `at_trial_end` (the default) bills it
     * with the plan at the trial end. `upfront` charges it at signup and at each change in the
     * trial, for the time until the trial end.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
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
        RequestOptions|array|null $requestOptions = null,
    ): AddonResponse {
        $params = Util::removeNulls(
            [
                'currency' => $currency,
                'name' => $name,
                'taxCategory' => $taxCategory,
                'description' => $description,
                'maxQuantity' => $maxQuantity,
                'minQuantity' => $minQuantity,
                'price' => $price,
                'priceTiers' => $priceTiers,
                'pricingModel' => $pricingModel,
                'trialBilling' => $trialBilling,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $id Addon Id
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
    ): AddonResponse {
        $params = Util::removeNulls(['locale' => $locale]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $id Addon Id
     * @param Currency|Clear|value-of<Currency>|null $currency The currency of the Addon
     * @param string|Clear|null $description description of the Addon, optional and must be at most 1000 characters
     * @param string|Clear|null $imageID Addon image id after its uploaded to S3.
     * Pass `null` to remove the existing image, omit to keep it unchanged.
     * @param int|Clear|null $maxQuantity The maximum quantity of the addon for each unit of the product.
     * Pass `null` to remove the limit, omit to keep it unchanged. Current subscriptions do not
     * change.
     * @param int|Clear|null $minQuantity The minimum quantity of the addon for each unit of the product. A value of 1 or more
     * makes the addon required. Omit it to keep the current value. Current subscriptions do
     * not change.
     * @param string|Clear|null $name name of the Addon, optional and must be at most 100 characters
     * @param int|Clear|null $price The unit price of a flat addon. For the volume and graduated pricing models, the server
     * stores the first tier price.
     * @param list<AddonPriceTier|AddonPriceTierShape>|Clear|null $priceTiers The tiers of a volume or a graduated addon. Omit them to keep the current tiers.
     * A change to the flat pricing model removes the tiers.
     * @param AddonPricingModel|Clear|value-of<AddonPricingModel>|null $pricingModel The pricing model of the addon. Omit it to keep the current model. A change applies to new
     * carts and later changes, not to renewals.
     * @param TaxCategory|Clear|value-of<TaxCategory>|null $taxCategory tax category of the Addon
     * @param AddonTrialBilling|Clear|value-of<AddonTrialBilling>|null $trialBilling When the addon bills in a trial of its subscription. Omit it to keep the current value.
     * A change applies to new signups and later changes, not to complete charges.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        Currency|Clear|string|null $currency = null,
        string|Clear|null $description = null,
        string|Clear|null $imageID = null,
        int|Clear|null $maxQuantity = null,
        int|Clear|null $minQuantity = null,
        string|Clear|null $name = null,
        int|Clear|null $price = null,
        array|Clear|null $priceTiers = null,
        AddonPricingModel|Clear|string|null $pricingModel = null,
        TaxCategory|Clear|string|null $taxCategory = null,
        AddonTrialBilling|Clear|string|null $trialBilling = null,
        RequestOptions|array|null $requestOptions = null,
    ): AddonResponse {
        $params = Util::removeNulls(
            [
                'currency' => $currency,
                'description' => $description,
                'imageID' => $imageID,
                'maxQuantity' => $maxQuantity,
                'minQuantity' => $minQuantity,
                'name' => $name,
                'price' => $price,
                'priceTiers' => $priceTiers,
                'pricingModel' => $pricingModel,
                'taxCategory' => $taxCategory,
                'trialBilling' => $trialBilling,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param bool $archived List archived addons. The default is false.
     * @param string $locale Shows the translated name, description and unit of the catalog entities in this
     * locale. The value must be a code from `GET /locales`, for example `fr`.
     * A field with no translation, an unknown code, or no code shows the base text.
     *
     * Do not send a text from a localized response back in a create or update request.
     * The base text then changes to the translated text.
     * @param int $pageNumber Page number default is 0
     * @param int $pageSize Page size default is 10 max is 100
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultPageNumberPagination<AddonResponse>
     *
     * @throws APIException
     */
    public function list(
        ?bool $archived = null,
        ?string $locale = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultPageNumberPagination {
        $params = Util::removeNulls(
            [
                'archived' => $archived,
                'locale' => $locale,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $id Addon Id
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $id Addon Id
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
     * @param string $id Addon Id
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updateImages(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): AddonUpdateImagesResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->updateImages($id, requestOptions: $requestOptions);

        return $response->parse();
    }
}
