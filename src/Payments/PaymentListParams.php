<?php

declare(strict_types=1);

namespace Dodopayments\Payments;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Payments\PaymentListParams\Currency;
use Dodopayments\Payments\PaymentListParams\SortBy;
use Dodopayments\Payments\PaymentListParams\SortOrder;
use Dodopayments\Payments\PaymentListParams\Status;

/**
 * @see Dodopayments\Services\PaymentsService::list()
 *
 * @phpstan-type PaymentListParamsShape = array{
 *   brandID?: string|null,
 *   createdAtGte?: \DateTimeInterface|null,
 *   createdAtLte?: \DateTimeInterface|null,
 *   currency?: null|Currency|value-of<Currency>,
 *   customerID?: string|null,
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 *   productID?: string|null,
 *   sortBy?: null|SortBy|value-of<SortBy>,
 *   sortOrder?: null|SortOrder|value-of<SortOrder>,
 *   status?: null|Status|value-of<Status>,
 *   subscriptionID?: string|null,
 * }
 */
final class PaymentListParams implements BaseModel
{
    /** @use SdkModel<PaymentListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * filter by Brand id.
     */
    #[Optional]
    public ?string $brandID;

    /**
     * Get events after this created time.
     */
    #[Optional]
    public ?\DateTimeInterface $createdAtGte;

    /**
     * Get events created before this time.
     */
    #[Optional]
    public ?\DateTimeInterface $createdAtLte;

    /**
     * Filter by currency.
     *
     * @var value-of<Currency>|null $currency
     */
    #[Optional(enum: Currency::class)]
    public ?string $currency;

    /**
     * Filter by customer id.
     */
    #[Optional]
    public ?string $customerID;

    /**
     * Page number default is 0. Capped to bound OFFSET-based deep pagination,
     * which forces Postgres to scan and discard every preceding row.
     */
    #[Optional]
    public ?int $pageNumber;

    /**
     * Page size default is 10 max is 100.
     */
    #[Optional]
    public ?int $pageSize;

    /**
     * Filter by product id.
     */
    #[Optional]
    public ?string $productID;

    /**
     * The field that sets the order of the list. The default is `created_at`.
     * With no `currency` filter, `amount` compares the stored USD equivalent of each payment,
     * at the exchange rate on the payment date. Thus two payments in one currency can be in a
     * different order than their `total_amount`, because the rates on their dates are different.
     * For some adaptive pricing payments, the stored value does not include the adaptive pricing
     * fee.
     * With a `currency` filter, `amount` compares `total_amount`.
     * Payments with the same value are in `created_at` order, then in `payment_id` order. These
     * orders also follow `sort_order`.
     *
     * @var value-of<SortBy>|null $sortBy
     */
    #[Optional(enum: SortBy::class)]
    public ?string $sortBy;

    /**
     * The direction of the sort. The default is `desc`.
     *
     * @var value-of<SortOrder>|null $sortOrder
     */
    #[Optional(enum: SortOrder::class)]
    public ?string $sortOrder;

    /**
     * Filter by status.
     *
     * @var value-of<Status>|null $status
     */
    #[Optional(enum: Status::class)]
    public ?string $status;

    /**
     * Filter by subscription id.
     */
    #[Optional]
    public ?string $subscriptionID;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Currency|value-of<Currency>|null $currency
     * @param SortBy|value-of<SortBy>|null $sortBy
     * @param SortOrder|value-of<SortOrder>|null $sortOrder
     * @param Status|value-of<Status>|null $status
     */
    public static function with(
        ?string $brandID = null,
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        Currency|string|null $currency = null,
        ?string $customerID = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        ?string $productID = null,
        SortBy|string|null $sortBy = null,
        SortOrder|string|null $sortOrder = null,
        Status|string|null $status = null,
        ?string $subscriptionID = null,
    ): self {
        $self = new self;

        null !== $brandID && $self['brandID'] = $brandID;
        null !== $createdAtGte && $self['createdAtGte'] = $createdAtGte;
        null !== $createdAtLte && $self['createdAtLte'] = $createdAtLte;
        null !== $currency && $self['currency'] = $currency;
        null !== $customerID && $self['customerID'] = $customerID;
        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;
        null !== $productID && $self['productID'] = $productID;
        null !== $sortBy && $self['sortBy'] = $sortBy;
        null !== $sortOrder && $self['sortOrder'] = $sortOrder;
        null !== $status && $self['status'] = $status;
        null !== $subscriptionID && $self['subscriptionID'] = $subscriptionID;

        return $self;
    }

    /**
     * filter by Brand id.
     */
    public function withBrandID(string $brandID): self
    {
        $self = clone $this;
        $self['brandID'] = $brandID;

        return $self;
    }

    /**
     * Get events after this created time.
     */
    public function withCreatedAtGte(\DateTimeInterface $createdAtGte): self
    {
        $self = clone $this;
        $self['createdAtGte'] = $createdAtGte;

        return $self;
    }

    /**
     * Get events created before this time.
     */
    public function withCreatedAtLte(\DateTimeInterface $createdAtLte): self
    {
        $self = clone $this;
        $self['createdAtLte'] = $createdAtLte;

        return $self;
    }

    /**
     * Filter by currency.
     *
     * @param Currency|value-of<Currency> $currency
     */
    public function withCurrency(Currency|string $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }

    /**
     * Filter by customer id.
     */
    public function withCustomerID(string $customerID): self
    {
        $self = clone $this;
        $self['customerID'] = $customerID;

        return $self;
    }

    /**
     * Page number default is 0. Capped to bound OFFSET-based deep pagination,
     * which forces Postgres to scan and discard every preceding row.
     */
    public function withPageNumber(int $pageNumber): self
    {
        $self = clone $this;
        $self['pageNumber'] = $pageNumber;

        return $self;
    }

    /**
     * Page size default is 10 max is 100.
     */
    public function withPageSize(int $pageSize): self
    {
        $self = clone $this;
        $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * Filter by product id.
     */
    public function withProductID(string $productID): self
    {
        $self = clone $this;
        $self['productID'] = $productID;

        return $self;
    }

    /**
     * The field that sets the order of the list. The default is `created_at`.
     * With no `currency` filter, `amount` compares the stored USD equivalent of each payment,
     * at the exchange rate on the payment date. Thus two payments in one currency can be in a
     * different order than their `total_amount`, because the rates on their dates are different.
     * For some adaptive pricing payments, the stored value does not include the adaptive pricing
     * fee.
     * With a `currency` filter, `amount` compares `total_amount`.
     * Payments with the same value are in `created_at` order, then in `payment_id` order. These
     * orders also follow `sort_order`.
     *
     * @param SortBy|value-of<SortBy> $sortBy
     */
    public function withSortBy(SortBy|string $sortBy): self
    {
        $self = clone $this;
        $self['sortBy'] = $sortBy;

        return $self;
    }

    /**
     * The direction of the sort. The default is `desc`.
     *
     * @param SortOrder|value-of<SortOrder> $sortOrder
     */
    public function withSortOrder(SortOrder|string $sortOrder): self
    {
        $self = clone $this;
        $self['sortOrder'] = $sortOrder;

        return $self;
    }

    /**
     * Filter by status.
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Filter by subscription id.
     */
    public function withSubscriptionID(string $subscriptionID): self
    {
        $self = clone $this;
        $self['subscriptionID'] = $subscriptionID;

        return $self;
    }
}
