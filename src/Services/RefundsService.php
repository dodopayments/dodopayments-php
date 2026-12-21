<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Misc\Currency;
use Dodopayments\Payments\RefundListItem;
use Dodopayments\Refunds\Refund;
use Dodopayments\Refunds\RefundCreateParams\Item;
use Dodopayments\Refunds\RefundListParams\BillingCountry;
use Dodopayments\Refunds\RefundListParams\SortBy;
use Dodopayments\Refunds\RefundListParams\SortOrder;
use Dodopayments\Refunds\RefundListParams\Status;
use Dodopayments\Refunds\RefundListParams\Status1;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\RefundsContract;

/**
 * @phpstan-import-type ItemShape from \Dodopayments\Refunds\RefundCreateParams\Item
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class RefundsService implements RefundsContract
{
    /**
     * @api
     */
    public RefundsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new RefundsRawService($client);
    }

    /**
     * @api
     *
     * @param string $paymentID the unique identifier of the payment to be refunded
     * @param Currency|value-of<Currency>|null $currency The currency of every `items[].amount`. It must be the currency the customer paid in.
     * Without it, the amounts are in the settlement currency.
     * @param list<Item|ItemShape>|null $items Partially Refund an Individual Item
     * @param array<string,MetadataItemShape> $metadata additional metadata associated with the refund
     * @param string|null $reason The reason for the refund, if any. Maximum length is 3000 characters. Optional.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $paymentID,
        Currency|string|null $currency = null,
        ?array $items = null,
        ?array $metadata = null,
        ?string $reason = null,
        RequestOptions|array|null $requestOptions = null,
    ): Refund {
        $params = Util::removeNulls(
            [
                'paymentID' => $paymentID,
                'currency' => $currency,
                'items' => $items,
                'metadata' => $metadata,
                'reason' => $reason,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param string $refundID Refund Id
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $refundID,
        RequestOptions|array|null $requestOptions = null
    ): Refund {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($refundID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * @param int $amountGte get the refunds with an `amount` that is equal to or more than this value, in the
     * smallest unit of the refund currency
     * @param int $amountLte get the refunds with an `amount` that is equal to or less than this value, in the
     * smallest unit of the refund currency
     * @param list<BillingCountry|value-of<BillingCountry>> $billingCountry Filter by the billing country of the refunded payment. Each refund in the list is for
     * a payment with one of these countries.
     * @param \DateTimeInterface $createdAtGte Get events after this created time
     * @param \DateTimeInterface $createdAtLte Get events created before this time
     * @param \Dodopayments\Refunds\RefundListParams\Currency|value-of<\Dodopayments\Refunds\RefundListParams\Currency> $currency Filter by currency
     * @param string $customerID Filter by customer_id
     * @param int $pageNumber Page number default is 0
     * @param int $pageSize Page size default is 10 max is 100
     * @param string $q Find the refunds that contain this text in the refund id, the payment id, or the id,
     * name or email of the customer. The customer match needs the `customers:read` scope.
     * The text has 3 to 100 characters.
     * @param SortBy|value-of<SortBy> $sortBy The field that sets the order of the list. The default is `created_at`.
     * `amount` needs a `currency` filter. Refunds with the same value are in `created_at`
     * order, then in `refund_id` order. These orders also follow `sort_order`.
     * @param SortOrder|value-of<SortOrder> $sortOrder The direction of the sort. The default is `desc`.
     * @param Status|value-of<Status> $status Filter by status
     * @param list<Status1|value-of<Status1>> $statuses Filter by more than one status. Each refund in the list has one of these statuses.
     * With `status`, each refund must also have that status.
     * @param string $subscriptionID Filter by subscription id
     * @param RequestOpts|null $requestOptions
     *
     * @return DefaultPageNumberPagination<RefundListItem>
     *
     * @throws APIException
     */
    public function list(
        ?int $amountGte = null,
        ?int $amountLte = null,
        ?array $billingCountry = null,
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        \Dodopayments\Refunds\RefundListParams\Currency|string|null $currency = null,
        ?string $customerID = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        ?string $q = null,
        SortBy|string|null $sortBy = null,
        SortOrder|string|null $sortOrder = null,
        Status|string|null $status = null,
        ?array $statuses = null,
        ?string $subscriptionID = null,
        RequestOptions|array|null $requestOptions = null,
    ): DefaultPageNumberPagination {
        $params = Util::removeNulls(
            [
                'amountGte' => $amountGte,
                'amountLte' => $amountLte,
                'billingCountry' => $billingCountry,
                'createdAtGte' => $createdAtGte,
                'createdAtLte' => $createdAtLte,
                'currency' => $currency,
                'customerID' => $customerID,
                'pageNumber' => $pageNumber,
                'pageSize' => $pageSize,
                'q' => $q,
                'sortBy' => $sortBy,
                'sortOrder' => $sortOrder,
                'status' => $status,
                'statuses' => $statuses,
                'subscriptionID' => $subscriptionID,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
