<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts;

use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Customers\Customer;
use Dodopayments\Customers\CustomerGetPaymentMethodsResponse;
use Dodopayments\Customers\CustomerListCreditEntitlementsResponse;
use Dodopayments\Customers\CustomerListEntitlementGrantsParams\IntegrationType;
use Dodopayments\Customers\CustomerListEntitlementGrantsParams\Status;
use Dodopayments\Customers\CustomerListEntitlementsResponse;
use Dodopayments\Customers\CustomerListParams\BillingCountry;
use Dodopayments\Customers\CustomerListParams\SortBy;
use Dodopayments\Customers\CustomerListParams\SortOrder;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Entitlements\Grants\EntitlementGrant;
use Dodopayments\Misc\CountryCode;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\Locale;
use Dodopayments\RequestOptions;

/**
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
interface CustomersContract
{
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
    ): Customer;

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
    ): Customer;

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
    ): Customer;

    /**
     * @api
     *
     * @param list<BillingCountry|value-of<BillingCountry>> $billingCountry Filter by billing country. Each customer in the list has a minimum of one payment
     * with one of these countries.
     * @param \DateTimeInterface $createdAtGte Filter customers created on or after this timestamp
     * @param \DateTimeInterface $createdAtLte Filter customers created on or before this timestamp
     * @param string $email Filter by customer email
     * @param bool $hasActiveSubscription With `true`, the list has only the customers with a minimum of one subscription that
     * gives access: status `active` or `past_due`. With `false`, the list has only the
     * customers with no such subscription.
     * @param bool $hasSucceededPayment With `true`, the list has only the customers with a minimum of one succeeded payment.
     * With `false`, the list has only the customers with no succeeded payment.
     * @param string $name Filter by customer name (partial match, case-insensitive)
     * @param int $pageNumber Page number default is 0
     * @param int $pageSize Page size default is 10 max is 100
     * @param string $q Find the customers that contain this text in the customer id, the name or the email.
     * The text has 3 to 100 characters.
     * @param SortBy|value-of<SortBy> $sortBy The field that sets the order of the list. The default is `created_at`. Customers with
     * the same value are in `created_at` order, then in `customer_id` order. These orders also
     * follow `sort_order`.
     * @param SortOrder|value-of<SortOrder> $sortOrder The direction of the sort. The default is `desc`.
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultPageNumberPagination<Customer>
     *
     * @throws APIException
     */
    public function list(
        ?array $billingCountry = null,
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        ?string $email = null,
        ?bool $hasActiveSubscription = null,
        ?bool $hasSucceededPayment = null,
        ?string $name = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        ?string $q = null,
        SortBy|string|null $sortBy = null,
        SortOrder|string|null $sortOrder = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultPageNumberPagination;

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
    ): mixed;

    /**
     * @api
     *
     * @param string $customerID Customer ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listCreditEntitlements(
        string $customerID,
        RequestOptions|array|null $requestOptions = null
    ): CustomerListCreditEntitlementsResponse;

    /**
     * @api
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
    ): DefaultPageNumberPagination;

    /**
     * @api
     *
     * @param string $customerID Customer ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listEntitlements(
        string $customerID,
        RequestOptions|array|null $requestOptions = null
    ): CustomerListEntitlementsResponse;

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
    ): CustomerGetPaymentMethodsResponse;
}
