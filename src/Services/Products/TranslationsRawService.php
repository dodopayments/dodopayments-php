<?php

declare(strict_types=1);

namespace Dodopayments\Services\Products;

use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Misc\Locale;
use Dodopayments\Products\Translations\ProductTranslation;
use Dodopayments\Products\Translations\ProductTranslationsListResponse;
use Dodopayments\Products\Translations\TranslationDeleteParams;
use Dodopayments\Products\Translations\TranslationListParams;
use Dodopayments\Products\Translations\TranslationUpdateParams;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\Products\TranslationsRawContract;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class TranslationsRawService implements TranslationsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Creates or replaces the translation of one locale. The response is 201 for a new
     * locale and 200 for a replaced locale.
     *
     * @param Locale|value-of<Locale> $locale Path param: A locale that the checkout and the customer portal can show.
     *
     * The codes are a copy of the checkout locales. `GET /locales` lists them.
     * @param array{
     *   id: string,
     *   description?: string|null,
     *   name?: string|null,
     *   receiptNote?: string|null,
     * }|TranslationUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ProductTranslation>
     *
     * @throws APIException
     */
    public function update(
        Locale|string $locale,
        array|TranslationUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TranslationUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['products/%1$s/translations/%2$s', $id, $locale],
            body: (object) array_diff_key($parsed, array_flip(['id'])),
            options: $options,
            convert: ProductTranslation::class,
        );
    }

    /**
     * @api
     *
     * Lists the translations, for all the locales or for the locales of the filter.
     *
     * @param string $id Product Id
     * @param array{locale?: list<string>}|TranslationListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ProductTranslationsListResponse>
     *
     * @throws APIException
     */
    public function list(
        string $id,
        array|TranslationListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TranslationListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['products/%1$s/translations', $id],
            query: $parsed,
            options: $options,
            convert: ProductTranslationsListResponse::class,
        );
    }

    /**
     * @api
     *
     * Deletes the translation of one locale.
     *
     * @param Locale|value-of<Locale> $locale A locale that the checkout and the customer portal can show.
     *
     * The codes are a copy of the checkout locales. `GET /locales` lists them.
     * @param array{id: string}|TranslationDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        Locale|string $locale,
        array|TranslationDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TranslationDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['products/%1$s/translations/%2$s', $id, $locale],
            options: $options,
            convert: null,
        );
    }
}
