<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Addons\AddonCreateParams;
use Dodopayments\Addons\AddonListParams;
use Dodopayments\Addons\AddonPriceTier;
use Dodopayments\Addons\AddonPricingModel;
use Dodopayments\Addons\AddonResponse;
use Dodopayments\Addons\AddonRetrieveParams;
use Dodopayments\Addons\AddonTrialBilling;
use Dodopayments\Addons\AddonUpdateImagesResponse;
use Dodopayments\Addons\AddonUpdateParams;
use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\TaxCategory;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\AddonsRawContract;

/**
 * @phpstan-import-type AddonPriceTierShape from \Dodopayments\Addons\AddonPriceTier
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class AddonsRawService implements AddonsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * @param array{
     *   currency: value-of<Currency>,
     *   name: string,
     *   taxCategory: TaxCategory|value-of<TaxCategory>,
     *   description?: string|null,
     *   maxQuantity?: int|null,
     *   minQuantity?: int,
     *   price?: int|null,
     *   priceTiers?: list<AddonPriceTier|AddonPriceTierShape>|null,
     *   pricingModel?: AddonPricingModel|value-of<AddonPricingModel>,
     *   trialBilling?: AddonTrialBilling|value-of<AddonTrialBilling>,
     * }|AddonCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AddonResponse>
     *
     * @throws APIException
     */
    public function create(
        array|AddonCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = AddonCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'addons',
            body: (object) $parsed,
            options: $options,
            convert: AddonResponse::class,
        );
    }

    /**
     * @api
     *
     * @param string $id Addon Id
     * @param array{locale?: string}|AddonRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AddonResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        array|AddonRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = AddonRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['addons/%1$s', $id],
            query: $parsed,
            options: $options,
            convert: AddonResponse::class,
        );
    }

    /**
     * @api
     *
     * @param string $id Addon Id
     * @param array{
     *   currency?: value-of<Currency>,
     *   description?: string|null,
     *   imageID?: string|null,
     *   maxQuantity?: int|null,
     *   minQuantity?: int|null,
     *   name?: string|null,
     *   price?: int|null,
     *   priceTiers?: list<AddonPriceTier|AddonPriceTierShape>|null,
     *   pricingModel?: AddonPricingModel|value-of<AddonPricingModel>|null,
     *   taxCategory?: TaxCategory|value-of<TaxCategory>|null,
     *   trialBilling?: AddonTrialBilling|value-of<AddonTrialBilling>|null,
     * }|AddonUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AddonResponse>
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|AddonUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = AddonUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['addons/%1$s', $id],
            body: (object) $parsed,
            options: $options,
            convert: AddonResponse::class,
        );
    }

    /**
     * @api
     *
     * @param array{
     *   archived?: bool, locale?: string, pageNumber?: int, pageSize?: int
     * }|AddonListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultPageNumberPagination<AddonResponse>>
     *
     * @throws APIException
     */
    public function list(
        array|AddonListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = AddonListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'addons',
            query: Util::array_transform_keys(
                $parsed,
                ['pageNumber' => 'page_number', 'pageSize' => 'page_size']
            ),
            options: $options,
            convert: AddonResponse::class,
            page: DefaultPageNumberPagination::class,
        );
    }

    /**
     * @api
     *
     * @param string $id Addon Id
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['addons/%1$s', $id],
            options: $requestOptions,
            convert: null,
        );
    }

    /**
     * @api
     *
     * @param string $id Addon Id
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function unarchive(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['addons/%1$s/unarchive', $id],
            options: $requestOptions,
            convert: null,
        );
    }

    /**
     * @api
     *
     * @param string $id Addon Id
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AddonUpdateImagesResponse>
     *
     * @throws APIException
     */
    public function updateImages(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['addons/%1$s/images', $id],
            options: $requestOptions,
            convert: AddonUpdateImagesResponse::class,
        );
    }
}
