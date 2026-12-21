<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\Customers\Customer;
use Dodopayments\Customers\CustomerCreateParams;
use Dodopayments\Customers\CustomerDeletePaymentMethodParams;
use Dodopayments\Customers\CustomerGetPaymentMethodsResponse;
use Dodopayments\Customers\CustomerListCreditEntitlementsResponse;
use Dodopayments\Customers\CustomerListEntitlementGrantsParams;
use Dodopayments\Customers\CustomerListEntitlementGrantsParams\IntegrationType;
use Dodopayments\Customers\CustomerListEntitlementGrantsParams\Status;
use Dodopayments\Customers\CustomerListEntitlementsResponse;
use Dodopayments\Customers\CustomerListParams;
use Dodopayments\Customers\CustomerListParams\BillingCountry;
use Dodopayments\Customers\CustomerListParams\SortBy;
use Dodopayments\Customers\CustomerListParams\SortOrder;
use Dodopayments\Customers\CustomerRetrievePaymentMethodsParams;
use Dodopayments\Customers\CustomerUpdateParams;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Entitlements\Grants\EntitlementGrant;
use Dodopayments\Misc\CountryCode;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\Locale;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\CustomersRawContract;

/**
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class CustomersRawService implements CustomersRawContract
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
     *   email: string,
     *   name: string,
     *   metadata?: array<string,MetadataItemShape>,
     *   phoneNumber?: string|null,
     *   preferredLocale?: value-of<Locale>,
     * }|CustomerCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Customer>
     *
     * @throws APIException
     */
    public function create(
        array|CustomerCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CustomerCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'customers',
            body: (object) $parsed,
            options: $options,
            convert: Customer::class,
        );
    }

    /**
     * @api
     *
     * @param string $customerID Customer Id
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Customer>
     *
     * @throws APIException
     */
    public function retrieve(
        string $customerID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['customers/%1$s', $customerID],
            options: $requestOptions,
            convert: Customer::class,
        );
    }

    /**
     * @api
     *
     * @param string $customerID Customer Id
     * @param array{
     *   email?: string|null,
     *   metadata?: array<string,MetadataItemShape>|null,
     *   name?: string|null,
     *   phoneNumber?: string|null,
     *   preferredLocale?: value-of<Locale>,
     * }|CustomerUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Customer>
     *
     * @throws APIException
     */
    public function update(
        string $customerID,
        array|CustomerUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CustomerUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['customers/%1$s', $customerID],
            body: (object) $parsed,
            options: $options,
            convert: Customer::class,
        );
    }

    /**
     * @api
     *
     * @param array{
     *   billingCountry?: list<BillingCountry|value-of<BillingCountry>>,
     *   createdAtGte?: \DateTimeInterface,
     *   createdAtLte?: \DateTimeInterface,
     *   email?: string,
     *   hasActiveSubscription?: bool,
     *   hasSucceededPayment?: bool,
     *   name?: string,
     *   pageNumber?: int,
     *   pageSize?: int,
     *   q?: string,
     *   sortBy?: SortBy|value-of<SortBy>,
     *   sortOrder?: SortOrder|value-of<SortOrder>,
     * }|CustomerListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultPageNumberPagination<Customer>>
     *
     * @throws APIException
     */
    public function list(
        array|CustomerListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CustomerListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'customers',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'billingCountry' => 'billing_country',
                    'createdAtGte' => 'created_at_gte',
                    'createdAtLte' => 'created_at_lte',
                    'hasActiveSubscription' => 'has_active_subscription',
                    'hasSucceededPayment' => 'has_succeeded_payment',
                    'pageNumber' => 'page_number',
                    'pageSize' => 'page_size',
                    'sortBy' => 'sort_by',
                    'sortOrder' => 'sort_order',
                ],
            ),
            options: $options,
            convert: Customer::class,
            page: DefaultPageNumberPagination::class,
        );
    }

    /**
     * @api
     *
     * @param string $paymentMethodID Payment Method Id
     * @param array{customerID: string}|CustomerDeletePaymentMethodParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function deletePaymentMethod(
        string $paymentMethodID,
        array|CustomerDeletePaymentMethodParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CustomerDeletePaymentMethodParams::parseRequest(
            $params,
            $requestOptions,
        );
        $customerID = $parsed['customerID'];
        unset($parsed['customerID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: [
                'customers/%1$s/payment-methods/%2$s', $customerID, $paymentMethodID,
            ],
            options: $options,
            convert: null,
        );
    }

    /**
     * @api
     *
     * List all credit entitlements for a customer with their current balances
     *
     * @param string $customerID Customer ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CustomerListCreditEntitlementsResponse>
     *
     * @throws APIException
     */
    public function listCreditEntitlements(
        string $customerID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['customers/%1$s/credit-entitlements', $customerID],
            options: $requestOptions,
            convert: CustomerListCreditEntitlementsResponse::class,
        );
    }

    /**
     * @api
     *
     * List all of a customer's entitlement grants across every entitlement.
     * One row per grant.
     *
     * @param string $customerID Customer ID
     * @param array{
     *   integrationType?: value-of<IntegrationType>,
     *   pageNumber?: int,
     *   pageSize?: int,
     *   status?: Status|value-of<Status>,
     * }|CustomerListEntitlementGrantsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DefaultPageNumberPagination<EntitlementGrant>>
     *
     * @throws APIException
     */
    public function listEntitlementGrants(
        string $customerID,
        array|CustomerListEntitlementGrantsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CustomerListEntitlementGrantsParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['customers/%1$s/entitlement-grants', $customerID],
            query: Util::array_transform_keys(
                $parsed,
                [
                    'integrationType' => 'integration_type',
                    'pageNumber' => 'page_number',
                    'pageSize' => 'page_size',
                ],
            ),
            options: $options,
            convert: EntitlementGrant::class,
            page: DefaultPageNumberPagination::class,
        );
    }

    /**
     * @api
     *
     * List all entitlement grants delivered (or in flight) to a customer.
     *
     * @param string $customerID Customer ID
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CustomerListEntitlementsResponse>
     *
     * @throws APIException
     */
    public function listEntitlements(
        string $customerID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['customers/%1$s/entitlements', $customerID],
            options: $requestOptions,
            convert: CustomerListEntitlementsResponse::class,
        );
    }

    /**
     * @api
     *
     * @param string $customerID Customer Id
     * @param array{
     *   billingCountry?: value-of<CountryCode>, currency?: value-of<Currency>
     * }|CustomerRetrievePaymentMethodsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CustomerGetPaymentMethodsResponse>
     *
     * @throws APIException
     */
    public function retrievePaymentMethods(
        string $customerID,
        array|CustomerRetrievePaymentMethodsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CustomerRetrievePaymentMethodsParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['customers/%1$s/payment-methods', $customerID],
            query: Util::array_transform_keys(
                $parsed,
                ['billingCountry' => 'billing_country']
            ),
            options: $options,
            convert: CustomerGetPaymentMethodsResponse::class,
        );
    }
}
