<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Misc\Currency;
use Dodopayments\Payments\AttachExistingCustomer;
use Dodopayments\Payments\BillingAddress;
use Dodopayments\Payments\IntentStatus;
use Dodopayments\Payments\ManualRetry;
use Dodopayments\Payments\ManualRetryState;
use Dodopayments\Payments\NewCustomer;
use Dodopayments\Payments\OneTimeProductCartItem;
use Dodopayments\Payments\Payment;
use Dodopayments\Payments\PaymentGetLineItemsResponse;
use Dodopayments\Payments\PaymentListParams\BillingCountry;
use Dodopayments\Payments\PaymentListParams\SortBy;
use Dodopayments\Payments\PaymentListParams\SortOrder;
use Dodopayments\Payments\PaymentListParams\Status;
use Dodopayments\Payments\PaymentListResponse;
use Dodopayments\Payments\PaymentMethodTypes;
use Dodopayments\Payments\PaymentNewResponse;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\PaymentsContract;

/**
 * @phpstan-import-type BillingAddressShape from \Dodopayments\Payments\BillingAddress
 * @phpstan-import-type CustomerRequestShape from \Dodopayments\Payments\CustomerRequest
 * @phpstan-import-type OneTimeProductCartItemShape from \Dodopayments\Payments\OneTimeProductCartItem
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class PaymentsService implements PaymentsContract
{
    /**
     * @api
     */
    public PaymentsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new PaymentsRawService($client);
    }

    /**
     * @deprecated
     *
     * @api
     *
     * @param BillingAddress|BillingAddressShape $billing Billing address details for the payment
     * @param CustomerRequestShape $customer Customer information for the payment
     * @param list<OneTimeProductCartItem|OneTimeProductCartItemShape> $productCart List of products in the cart. Must contain at least 1 and at most 100 items.
     * @param bool|null $adaptiveCurrencyFeesInclusive Whether adaptive currency fees should be included in the price (true) or added on top (false).
     * If not specified, defaults to the business-level setting.
     * @param bool|null $allowUpsell If false, the customer gets no upsell offers after this purchase. The offers come from the
     * live upsell funnel of a product in the cart. You must also set `payment_link` to true.
     *
     * Default is true
     * @param list<PaymentMethodTypes|value-of<PaymentMethodTypes>>|null $allowedPaymentMethodTypes List of payment methods allowed during checkout.
     *
     * Customers will **never** see payment methods that are **not** in this list.
     * However, adding a method here **does not guarantee** customers will see it.
     * Availability still depends on other factors (e.g., customer location, merchant settings).
     * @param Currency|value-of<Currency>|null $billingCurrency Fix the currency in which the end customer is billed.
     * If Dodo Payments cannot support that currency for this transaction, it will not proceed
     * @param string|null $customerBusinessName Optional business / legal name associated with the tax id. When provided
     * together with a valid tax id for a B2B purchase, this name is rendered
     * on the invoice instead of the customer's personal name.
     * @param string|null $discountCode DEPRECATED: Use discount_codes instead. Cannot be used together with discount_codes.
     * @param list<string>|null $discountCodes Stacked discount codes to apply, in order of application. Max 20.
     * Cannot be used together with discount_code.
     * @param bool|null $force3DS Override merchant default 3DS behaviour for this payment
     * @param array<string,MetadataItemShape> $metadata Additional metadata associated with the payment.
     * Defaults to empty if not provided.
     * @param bool|null $paymentLink Whether to generate a payment link. Defaults to false if not specified.
     * @param string|null $paymentMethodID Optional payment method ID to use for this payment.
     * If provided, customer_id must also be provided.
     * The payment method will be validated for eligibility with the payment's currency.
     * @param bool $redirectImmediately If true, redirects the customer immediately after payment completion
     * False by default
     * @param bool $requirePhoneNumber If true, the customer's phone number is required to create this payment.
     * Typically set alongside `payment_link=true` so merchants can enforce phone
     * collection on the hosted payment page. Defaults to false.
     * @param string|null $returnURL Optional URL to redirect the customer after payment.
     * Must be a valid URL if provided.
     * @param bool|null $shortLink If true, returns a shortened payment link.
     * Defaults to false if not specified.
     * @param bool $showSavedPaymentMethods Display saved payment methods of a returning customer
     * False by default
     * @param string|null $taxID Tax ID in case the payment is B2B. If tax id validation fails the payment creation will fail
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        BillingAddress|array $billing,
        AttachExistingCustomer|array|NewCustomer $customer,
        array $productCart,
        ?bool $adaptiveCurrencyFeesInclusive = null,
        ?bool $allowUpsell = null,
        ?array $allowedPaymentMethodTypes = null,
        Currency|string|null $billingCurrency = null,
        ?string $customerBusinessName = null,
        ?string $discountCode = null,
        ?array $discountCodes = null,
        ?bool $force3DS = null,
        ?array $metadata = null,
        ?bool $paymentLink = null,
        ?string $paymentMethodID = null,
        ?bool $redirectImmediately = null,
        ?bool $requirePhoneNumber = null,
        ?string $returnURL = null,
        ?bool $shortLink = null,
        ?bool $showSavedPaymentMethods = null,
        ?string $taxID = null,
        RequestOptions|array|null $requestOptions = null,
    ): PaymentNewResponse {
        $params = Util::removeNulls(
            [
                'billing' => $billing,
                'customer' => $customer,
                'productCart' => $productCart,
                'adaptiveCurrencyFeesInclusive' => $adaptiveCurrencyFeesInclusive,
                'allowUpsell' => $allowUpsell,
                'allowedPaymentMethodTypes' => $allowedPaymentMethodTypes,
                'billingCurrency' => $billingCurrency,
                'customerBusinessName' => $customerBusinessName,
                'discountCode' => $discountCode,
                'discountCodes' => $discountCodes,
                'force3DS' => $force3DS,
                'metadata' => $metadata,
                'paymentLink' => $paymentLink,
                'paymentMethodID' => $paymentMethodID,
                'redirectImmediately' => $redirectImmediately,
                'requirePhoneNumber' => $requirePhoneNumber,
                'returnURL' => $returnURL,
                'shortLink' => $shortLink,
                'showSavedPaymentMethods' => $showSavedPaymentMethods,
                'taxID' => $taxID,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $paymentID Payment Id
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $paymentID,
        RequestOptions|array|null $requestOptions = null
    ): Payment {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($paymentID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param list<BillingCountry|value-of<BillingCountry>> $billingCountry Filter by the billing country. Each payment in the list has one of these countries.
     * @param string $brandID filter by Brand id
     * @param list<string> $cardNetwork Filter by the card network, for example `Visa` or `Mastercard`. The filter ignores
     * the case of letters. Each payment in the list has one of these networks.
     * @param \DateTimeInterface $createdAtGte Get events after this created time
     * @param \DateTimeInterface $createdAtLte Get events created before this time
     * @param \Dodopayments\Payments\PaymentListParams\Currency|value-of<\Dodopayments\Payments\PaymentListParams\Currency> $currency Filter by currency
     * @param string $customerID Filter by customer id
     * @param bool $hasDispute With `true`, the list has only the payments with a minimum of one dispute.
     * With `false`, the list has only the payments with no dispute.
     * @param bool $hasRefund With `true`, the list has only the payments with a minimum of one succeeded refund.
     * With `false`, the list has only the payments with no succeeded refund.
     * @param int $pageNumber Page number default is 0. Capped to bound OFFSET-based deep pagination,
     * which forces Postgres to scan and discard every preceding row.
     * @param int $pageSize Page size default is 10 max is 100
     * @param list<string> $paymentMethodType Filter by the payment method type, for example `credit`, `apple_pay` or `upi_collect`.
     * Each payment in the list has one of these types.
     * @param string $productID Filter by product id
     * @param string $q Find the payments that contain this text in the payment id, the metadata, or the id,
     * name or email of the customer. The text has 3 to 100 characters.
     * @param SortBy|value-of<SortBy> $sortBy The field that sets the order of the list. The default is `created_at`.
     * With no `currency` filter, `amount` compares the stored USD equivalent of each payment,
     * at the exchange rate on the payment date. Thus two payments in one currency can be in a
     * different order than their `total_amount`, because the rates on their dates are different.
     * For some adaptive pricing payments, the stored value does not include the adaptive pricing
     * fee.
     * With a `currency` filter, `amount` compares `total_amount`.
     * Payments with the same value are in `created_at` order, then in `payment_id` order. These
     * orders also follow `sort_order`.
     * @param SortOrder|value-of<SortOrder> $sortOrder The direction of the sort. The default is `desc`.
     * @param Status|value-of<Status> $status Filter by status
     * @param list<IntentStatus|value-of<IntentStatus>> $statuses Filter by more than one status. Each payment in the list has one of these statuses.
     * With `status`, each payment must also have that status.
     * @param string $subscriptionID Filter by subscription id
     * @param int $totalAmountGte get the payments with a `total_amount` that is equal to or more than this value,
     * in the smallest unit of the payment currency
     * @param int $totalAmountLte get the payments with a `total_amount` that is equal to or less than this value,
     * in the smallest unit of the payment currency
     * @param bool $upsell With `true`, the list has only the payments of accepted upsell offers.
     * With `false`, the list has only the other payments.
     * @param string $upsellJourneyID Filter by the upsell journey. The list has each payment of its offers, also a failed one.
     * It does not have the first payment of the journey.
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultPageNumberPagination<PaymentListResponse>
     *
     * @throws APIException
     */
    public function list(
        ?array $billingCountry = null,
        ?string $brandID = null,
        ?array $cardNetwork = null,
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        \Dodopayments\Payments\PaymentListParams\Currency|string|null $currency = null,
        ?string $customerID = null,
        ?bool $hasDispute = null,
        ?bool $hasRefund = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        ?array $paymentMethodType = null,
        ?string $productID = null,
        ?string $q = null,
        SortBy|string|null $sortBy = null,
        SortOrder|string|null $sortOrder = null,
        Status|string|null $status = null,
        ?array $statuses = null,
        ?string $subscriptionID = null,
        ?int $totalAmountGte = null,
        ?int $totalAmountLte = null,
        ?bool $upsell = null,
        ?string $upsellJourneyID = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultPageNumberPagination {
        $params = Util::removeNulls(
            [
                'billingCountry' => $billingCountry,
                'brandID' => $brandID,
                'cardNetwork' => $cardNetwork,
                'createdAtGte' => $createdAtGte,
                'createdAtLte' => $createdAtLte,
                'currency' => $currency,
                'customerID' => $customerID,
                'hasDispute' => $hasDispute,
                'hasRefund' => $hasRefund,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
                'paymentMethodType' => $paymentMethodType,
                'productID' => $productID,
                'q' => $q,
                'sortBy' => $sortBy,
                'sortOrder' => $sortOrder,
                'status' => $status,
                'statuses' => $statuses,
                'subscriptionID' => $subscriptionID,
                'totalAmountGte' => $totalAmountGte,
                'totalAmountLte' => $totalAmountLte,
                'upsell' => $upsell,
                'upsellJourneyID' => $upsellJourneyID,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $paymentID Id of the open payment
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function cancel(
        string $paymentID,
        RequestOptions|array|null $requestOptions = null
    ): Payment {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->cancel($paymentID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $paymentID Payment Id
     * @param Currency|value-of<Currency> $currency The currency of the amounts. It must be the currency that the customer paid in. Without
     * it, the amounts are in the settlement currency.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveLineItems(
        string $paymentID,
        Currency|string|null $currency = null,
        RequestOptions|array|null $requestOptions = null,
    ): PaymentGetLineItemsResponse {
        $params = Util::removeNulls(['currency' => $currency]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveLineItems($paymentID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $paymentID Id of the failed payment
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveRetryState(
        string $paymentID,
        RequestOptions|array|null $requestOptions = null
    ): ManualRetryState {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveRetryState($paymentID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $paymentID Id of the failed payment
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retry(
        string $paymentID,
        RequestOptions|array|null $requestOptions = null
    ): ManualRetry {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retry($paymentID, requestOptions: $requestOptions);

        return $response->parse();
    }
}
