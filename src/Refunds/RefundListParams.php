<?php

declare(strict_types=1);

namespace Dodopayments\Refunds;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Refunds\RefundListParams\BillingCountry;
use Dodopayments\Refunds\RefundListParams\Currency;
use Dodopayments\Refunds\RefundListParams\SortBy;
use Dodopayments\Refunds\RefundListParams\SortOrder;
use Dodopayments\Refunds\RefundListParams\Status;
use Dodopayments\Refunds\RefundListParams\Status1;

/**
 * @see Dodopayments\Services\RefundsService::list()
 *
 * @phpstan-type RefundListParamsShape = array{
 *   amountGte?: int|null,
 *   amountLte?: int|null,
 *   billingCountry?: list<BillingCountry|value-of<BillingCountry>>|null,
 *   createdAtGte?: \DateTimeInterface|null,
 *   createdAtLte?: \DateTimeInterface|null,
 *   currency?: null|Currency|value-of<Currency>,
 *   customerID?: string|null,
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 *   q?: string|null,
 *   sortBy?: null|SortBy|value-of<SortBy>,
 *   sortOrder?: null|SortOrder|value-of<SortOrder>,
 *   status?: null|Status|value-of<Status>,
 *   statuses?: list<Status1|value-of<Status1>>|null,
 *   subscriptionID?: string|null,
 * }
 */
final class RefundListParams implements BaseModel
{
    /** @use SdkModel<RefundListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Get the refunds with an `amount` that is equal to or more than this value, in the
     * smallest unit of the refund currency.
     */
    #[Optional]
    public ?int $amountGte;

    /**
     * Get the refunds with an `amount` that is equal to or less than this value, in the
     * smallest unit of the refund currency.
     */
    #[Optional]
    public ?int $amountLte;

    /**
     * Filter by the billing country of the refunded payment. Each refund in the list is for
     * a payment with one of these countries.
     *
     * @var list<value-of<BillingCountry>>|null $billingCountry
     */
    #[Optional(list: BillingCountry::class)]
    public ?array $billingCountry;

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
     * Filter by customer_id.
     */
    #[Optional]
    public ?string $customerID;

    /**
     * Page number default is 0.
     */
    #[Optional]
    public ?int $pageNumber;

    /**
     * Page size default is 10 max is 100.
     */
    #[Optional]
    public ?int $pageSize;

    /**
     * Find the refunds that contain this text in the refund id, the payment id, or the id,
     * name or email of the customer. The customer match needs the `customers:read` scope.
     * The text has 3 to 100 characters.
     */
    #[Optional]
    public ?string $q;

    /**
     * The field that sets the order of the list. The default is `created_at`.
     * `amount` needs a `currency` filter. Refunds with the same value are in `created_at`
     * order, then in `refund_id` order. These orders also follow `sort_order`.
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
     * Filter by more than one status. Each refund in the list has one of these statuses.
     * With `status`, each refund must also have that status.
     *
     * @var list<value-of<Status1>>|null $statuses
     */
    #[Optional(list: Status1::class)]
    public ?array $statuses;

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
     * @param list<BillingCountry|value-of<BillingCountry>>|null $billingCountry
     * @param Currency|value-of<Currency>|null $currency
     * @param SortBy|value-of<SortBy>|null $sortBy
     * @param SortOrder|value-of<SortOrder>|null $sortOrder
     * @param Status|value-of<Status>|null $status
     * @param list<Status1|value-of<Status1>>|null $statuses
     */
    public static function with(
        ?int $amountGte = null,
        ?int $amountLte = null,
        ?array $billingCountry = null,
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        Currency|string|null $currency = null,
        ?string $customerID = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        ?string $q = null,
        SortBy|string|null $sortBy = null,
        SortOrder|string|null $sortOrder = null,
        Status|string|null $status = null,
        ?array $statuses = null,
        ?string $subscriptionID = null,
    ): self {
        $self = new self;

        null !== $amountGte && $self['amountGte'] = $amountGte;
        null !== $amountLte && $self['amountLte'] = $amountLte;
        null !== $billingCountry && $self['billingCountry'] = $billingCountry;
        null !== $createdAtGte && $self['createdAtGte'] = $createdAtGte;
        null !== $createdAtLte && $self['createdAtLte'] = $createdAtLte;
        null !== $currency && $self['currency'] = $currency;
        null !== $customerID && $self['customerID'] = $customerID;
        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;
        null !== $q && $self['q'] = $q;
        null !== $sortBy && $self['sortBy'] = $sortBy;
        null !== $sortOrder && $self['sortOrder'] = $sortOrder;
        null !== $status && $self['status'] = $status;
        null !== $statuses && $self['statuses'] = $statuses;
        null !== $subscriptionID && $self['subscriptionID'] = $subscriptionID;

        return $self;
    }

    /**
     * Get the refunds with an `amount` that is equal to or more than this value, in the
     * smallest unit of the refund currency.
     */
    public function withAmountGte(int $amountGte): self
    {
        $self = clone $this;
        $self['amountGte'] = $amountGte;

        return $self;
    }

    /**
     * Get the refunds with an `amount` that is equal to or less than this value, in the
     * smallest unit of the refund currency.
     */
    public function withAmountLte(int $amountLte): self
    {
        $self = clone $this;
        $self['amountLte'] = $amountLte;

        return $self;
    }

    /**
     * Filter by the billing country of the refunded payment. Each refund in the list is for
     * a payment with one of these countries.
     *
     * @param list<BillingCountry|value-of<BillingCountry>> $billingCountry
     */
    public function withBillingCountry(array $billingCountry): self
    {
        $self = clone $this;
        $self['billingCountry'] = $billingCountry;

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
     * Filter by customer_id.
     */
    public function withCustomerID(string $customerID): self
    {
        $self = clone $this;
        $self['customerID'] = $customerID;

        return $self;
    }

    /**
     * Page number default is 0.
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
     * Find the refunds that contain this text in the refund id, the payment id, or the id,
     * name or email of the customer. The customer match needs the `customers:read` scope.
     * The text has 3 to 100 characters.
     */
    public function withQ(string $q): self
    {
        $self = clone $this;
        $self['q'] = $q;

        return $self;
    }

    /**
     * The field that sets the order of the list. The default is `created_at`.
     * `amount` needs a `currency` filter. Refunds with the same value are in `created_at`
     * order, then in `refund_id` order. These orders also follow `sort_order`.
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
     * Filter by more than one status. Each refund in the list has one of these statuses.
     * With `status`, each refund must also have that status.
     *
     * @param list<Status1|value-of<Status1>> $statuses
     */
    public function withStatuses(array $statuses): self
    {
        $self = clone $this;
        $self['statuses'] = $statuses;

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
