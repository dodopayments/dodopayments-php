<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\Customers\Customer;
use Dodopayments\Customers\CustomerGetPaymentMethodsResponse;
use Dodopayments\Customers\CustomerListCreditEntitlementsResponse;
use Dodopayments\Customers\CustomerListEntitlementGrantsParams\IntegrationType;
use Dodopayments\Customers\CustomerListEntitlementGrantsParams\Status;
use Dodopayments\Customers\CustomerListEntitlementsResponse;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Entitlements\Grants\EntitlementGrant;
use Dodopayments\Misc\CountryCode;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\Locale;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\CustomersContract;
use Dodopayments\Services\Customers\CustomerPortalService;
use Dodopayments\Services\Customers\EmailsService;
use Dodopayments\Services\Customers\WalletsService;

/**
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class CustomersService implements CustomersContract
{
    /**
     * @api
     */
    public CustomersRawService $raw;

    /**
     * @api
     */
    public CustomerPortalService $customerPortal;

    /**
     * @api
     */
    public WalletsService $wallets;

    /**
     * @api
     */
    public EmailsService $emails;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new CustomersRawService($client);
        $this->customerPortal = new CustomerPortalService($client);
        $this->wallets = new WalletsService($client);
        $this->emails = new EmailsService($client);
    }

    /**
     * @api
     *
     * @param array<string,MetadataItemShape> $metadata Additional metadata for the customer
     * @param Locale|value-of<Locale>|null $preferredLocale The language of the customer emails, a code from `GET /locales`. With no value, the
     * emails are in English until a checkout or the customer portal sets a language.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $email,
        string $name,
        ?array $metadata = null,
        ?string $phoneNumber = null,
        Locale|string|null $preferredLocale = null,
        RequestOptions|array|null $requestOptions = null,
    ): Customer {
        $params = Util::removeNulls(
            [
                'email' => $email,
                'name' => $name,
                'metadata' => $metadata,
                'phoneNumber' => $phoneNumber,
                'preferredLocale' => $preferredLocale,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $customerID Customer Id
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $customerID,
        RequestOptions|array|null $requestOptions = null
    ): Customer {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($customerID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $customerID Customer Id
     * @param array<string,MetadataItemShape>|null $metadata Additional metadata for the customer
     * @param Locale|value-of<Locale>|null $preferredLocale The language of the customer emails, a code from `GET /locales`. A value replaces the
     * current language, and `null` removes it. Send this field only to change the language
     * on purpose. With no language, the emails are in English.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $customerID,
        ?string $email = null,
        ?array $metadata = null,
        ?string $name = null,
        ?string $phoneNumber = null,
        Locale|string|null $preferredLocale = null,
        RequestOptions|array|null $requestOptions = null,
    ): Customer {
        $params = Util::removeNulls(
            [
                'email' => $email,
                'metadata' => $metadata,
                'name' => $name,
                'phoneNumber' => $phoneNumber,
                'preferredLocale' => $preferredLocale,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($customerID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param \DateTimeInterface $createdAtGte Filter customers created on or after this timestamp
     * @param \DateTimeInterface $createdAtLte Filter customers created on or before this timestamp
     * @param string $email Filter by customer email
     * @param string $name Filter by customer name (partial match, case-insensitive)
     * @param int $pageNumber Page number default is 0
     * @param int $pageSize Page size default is 10 max is 100
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultPageNumberPagination<Customer>
     *
     * @throws APIException
     */
    public function list(
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        ?string $email = null,
        ?string $name = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultPageNumberPagination {
        $params = Util::removeNulls(
            [
                'createdAtGte' => $createdAtGte,
                'createdAtLte' => $createdAtLte,
                'email' => $email,
                'name' => $name,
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
     * @param string $paymentMethodID Payment Method Id
     * @param string $customerID Customer Id
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deletePaymentMethod(
        string $paymentMethodID,
        string $customerID,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['customerID' => $customerID]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->deletePaymentMethod($paymentMethodID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List all credit entitlements for a customer with their current balances
     *
     * @param string $customerID Customer ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listCreditEntitlements(
        string $customerID,
        RequestOptions|array|null $requestOptions = null
    ): CustomerListCreditEntitlementsResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->listCreditEntitlements($customerID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List all of a customer's entitlement grants across every entitlement.
     * One row per grant.
     *
     * @param string $customerID Customer ID
     * @param IntegrationType|value-of<IntegrationType> $integrationType Filter by integration type (e.g. `feature_flag`)
     * @param int $pageNumber Page number (default 0)
     * @param int $pageSize Page size (default 10, max 100)
     * @param Status|value-of<Status> $status Filter by grant status
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultPageNumberPagination<EntitlementGrant>
     *
     * @throws APIException
     */
    public function listEntitlementGrants(
        string $customerID,
        IntegrationType|string|null $integrationType = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        Status|string|null $status = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultPageNumberPagination {
        $params = Util::removeNulls(
            [
                'integrationType' => $integrationType,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
                'status' => $status,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->listEntitlementGrants($customerID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List all entitlement grants delivered (or in flight) to a customer.
     *
     * @param string $customerID Customer ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listEntitlements(
        string $customerID,
        RequestOptions|array|null $requestOptions = null
    ): CustomerListEntitlementsResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->listEntitlements($customerID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $customerID Customer Id
     * @param CountryCode|value-of<CountryCode> $billingCountry ISO country code alpha2 variant
     * @param Currency|value-of<Currency> $currency
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrievePaymentMethods(
        string $customerID,
        CountryCode|string|null $billingCountry = null,
        Currency|string|null $currency = null,
        RequestOptions|array|null $requestOptions = null,
    ): CustomerGetPaymentMethodsResponse {
        $params = Util::removeNulls(
            ['billingCountry' => $billingCountry, 'currency' => $currency]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrievePaymentMethods($customerID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
