<?php

declare(strict_types=1);

namespace Dodopayments\Customers;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Customers\CustomerListParams\BillingCountry;
use Dodopayments\Customers\CustomerListParams\SortBy;
use Dodopayments\Customers\CustomerListParams\SortOrder;

/**
 * @see Dodopayments\Services\CustomersService::list()
 *
 * @phpstan-type CustomerListParamsShape = array{
 *   billingCountry?: list<BillingCountry|value-of<BillingCountry>>|null,
 *   createdAtGte?: \DateTimeInterface|null,
 *   createdAtLte?: \DateTimeInterface|null,
 *   email?: string|null,
 *   hasActiveSubscription?: bool|null,
 *   hasSucceededPayment?: bool|null,
 *   name?: string|null,
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 *   q?: string|null,
 *   sortBy?: null|SortBy|value-of<SortBy>,
 *   sortOrder?: null|SortOrder|value-of<SortOrder>,
 * }
 */
final class CustomerListParams implements BaseModel
{
    /** @use SdkModel<CustomerListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Filter by billing country. Each customer in the list has a minimum of one payment
     * with one of these countries.
     *
     * @var list<value-of<BillingCountry>>|null $billingCountry
     */
    #[Optional(list: BillingCountry::class)]
    public ?array $billingCountry;

    /**
     * Filter customers created on or after this timestamp.
     */
    #[Optional]
    public ?\DateTimeInterface $createdAtGte;

    /**
     * Filter customers created on or before this timestamp.
     */
    #[Optional]
    public ?\DateTimeInterface $createdAtLte;

    /**
     * Filter by customer email.
     */
    #[Optional]
    public ?string $email;

    /**
     * With `true`, the list has only the customers with a minimum of one subscription that
     * gives access: status `active` or `past_due`. With `false`, the list has only the
     * customers with no such subscription.
     */
    #[Optional]
    public ?bool $hasActiveSubscription;

    /**
     * With `true`, the list has only the customers with a minimum of one succeeded payment.
     * With `false`, the list has only the customers with no succeeded payment.
     */
    #[Optional]
    public ?bool $hasSucceededPayment;

    /**
     * Filter by customer name (partial match, case-insensitive).
     */
    #[Optional]
    public ?string $name;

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
     * Find the customers that contain this text in the customer id, the name or the email.
     * The text has 3 to 100 characters.
     */
    #[Optional]
    public ?string $q;

    /**
     * The field that sets the order of the list. The default is `created_at`. Customers with
     * the same value are in `created_at` order, then in `customer_id` order. These orders also
     * follow `sort_order`.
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
     * @param SortBy|value-of<SortBy>|null $sortBy
     * @param SortOrder|value-of<SortOrder>|null $sortOrder
     */
    public static function with(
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
    ): self {
        $self = new self;

        null !== $billingCountry && $self['billingCountry'] = $billingCountry;
        null !== $createdAtGte && $self['createdAtGte'] = $createdAtGte;
        null !== $createdAtLte && $self['createdAtLte'] = $createdAtLte;
        null !== $email && $self['email'] = $email;
        null !== $hasActiveSubscription && $self['hasActiveSubscription'] = $hasActiveSubscription;
        null !== $hasSucceededPayment && $self['hasSucceededPayment'] = $hasSucceededPayment;
        null !== $name && $self['name'] = $name;
        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;
        null !== $q && $self['q'] = $q;
        null !== $sortBy && $self['sortBy'] = $sortBy;
        null !== $sortOrder && $self['sortOrder'] = $sortOrder;

        return $self;
    }

    /**
     * Filter by billing country. Each customer in the list has a minimum of one payment
     * with one of these countries.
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
     * Filter customers created on or after this timestamp.
     */
    public function withCreatedAtGte(\DateTimeInterface $createdAtGte): self
    {
        $self = clone $this;
        $self['createdAtGte'] = $createdAtGte;

        return $self;
    }

    /**
     * Filter customers created on or before this timestamp.
     */
    public function withCreatedAtLte(\DateTimeInterface $createdAtLte): self
    {
        $self = clone $this;
        $self['createdAtLte'] = $createdAtLte;

        return $self;
    }

    /**
     * Filter by customer email.
     */
    public function withEmail(string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    /**
     * With `true`, the list has only the customers with a minimum of one subscription that
     * gives access: status `active` or `past_due`. With `false`, the list has only the
     * customers with no such subscription.
     */
    public function withHasActiveSubscription(bool $hasActiveSubscription): self
    {
        $self = clone $this;
        $self['hasActiveSubscription'] = $hasActiveSubscription;

        return $self;
    }

    /**
     * With `true`, the list has only the customers with a minimum of one succeeded payment.
     * With `false`, the list has only the customers with no succeeded payment.
     */
    public function withHasSucceededPayment(bool $hasSucceededPayment): self
    {
        $self = clone $this;
        $self['hasSucceededPayment'] = $hasSucceededPayment;

        return $self;
    }

    /**
     * Filter by customer name (partial match, case-insensitive).
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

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
     * Find the customers that contain this text in the customer id, the name or the email.
     * The text has 3 to 100 characters.
     */
    public function withQ(string $q): self
    {
        $self = clone $this;
        $self['q'] = $q;

        return $self;
    }

    /**
     * The field that sets the order of the list. The default is `created_at`. Customers with
     * the same value are in `created_at` order, then in `customer_id` order. These orders also
     * follow `sort_order`.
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
}
