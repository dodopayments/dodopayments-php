<?php

declare(strict_types=1);

namespace Dodopayments\Disputes;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Disputes\DisputeListParams\BillingCountry;
use Dodopayments\Disputes\DisputeListParams\Currency;
use Dodopayments\Disputes\DisputeListParams\SortBy;
use Dodopayments\Disputes\DisputeListParams\SortOrder;

/**
 * @see Dodopayments\Services\DisputesService::list()
 *
 * @phpstan-type DisputeListParamsShape = array{
 *   amountGte?: int|null,
 *   amountLte?: int|null,
 *   billingCountry?: list<BillingCountry|value-of<BillingCountry>>|null,
 *   createdAtGte?: \DateTimeInterface|null,
 *   createdAtLte?: \DateTimeInterface|null,
 *   currency?: null|Currency|value-of<Currency>,
 *   customerID?: string|null,
 *   disputeStage?: null|\Dodopayments\Disputes\DisputeListParams\DisputeStage|value-of<\Dodopayments\Disputes\DisputeListParams\DisputeStage>,
 *   disputeStages?: list<DisputeStage|value-of<DisputeStage>>|null,
 *   disputeStatus?: null|\Dodopayments\Disputes\DisputeListParams\DisputeStatus|value-of<\Dodopayments\Disputes\DisputeListParams\DisputeStatus>,
 *   disputeStatuses?: list<DisputeStatus|value-of<DisputeStatus>>|null,
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 *   sortBy?: null|SortBy|value-of<SortBy>,
 *   sortOrder?: null|SortOrder|value-of<SortOrder>,
 * }
 */
final class DisputeListParams implements BaseModel
{
    /** @use SdkModel<DisputeListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Get the disputes with an `amount` that is equal to or more than this value, in the
     * smallest unit of the dispute currency.
     */
    #[Optional]
    public ?int $amountGte;

    /**
     * Get the disputes with an `amount` that is equal to or less than this value, in the
     * smallest unit of the dispute currency.
     */
    #[Optional]
    public ?int $amountLte;

    /**
     * Filter by the billing country of the disputed payment. Each dispute in the list is for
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
     * Filter by the currency of the disputed amount.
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
     * Filter by dispute stage.
     *
     * @var value-of<DisputeListParams\DisputeStage>|null $disputeStage
     */
    #[Optional(
        enum: DisputeListParams\DisputeStage::class
    )]
    public ?string $disputeStage;

    /**
     * Filter by more than one stage. Each dispute in the list has one of these stages.
     * With `dispute_stage`, each dispute must also have that stage.
     *
     * @var list<value-of<DisputeStage>>|null $disputeStages
     */
    #[Optional(list: DisputeStage::class)]
    public ?array $disputeStages;

    /**
     * Filter by dispute status.
     *
     * @var value-of<DisputeListParams\DisputeStatus>|null $disputeStatus
     */
    #[Optional(
        enum: DisputeListParams\DisputeStatus::class
    )]
    public ?string $disputeStatus;

    /**
     * Filter by more than one status. Each dispute in the list has one of these statuses.
     * With `dispute_status`, each dispute must also have that status.
     *
     * @var list<value-of<DisputeStatus>>|null $disputeStatuses
     */
    #[Optional(list: DisputeStatus::class)]
    public ?array $disputeStatuses;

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
     * The column that sets the order. The default is `created_at`. With `respond_by`, open
     * disputes are first, then the deadline in the direction of `sort_order`. To show the nearest
     * deadline first, send `sort_order=asc`.
     *
     * @var value-of<SortBy>|null $sortBy
     */
    #[Optional(enum: SortBy::class)]
    public ?string $sortBy;

    /**
     * The sort direction. The default is `desc`.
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
     * @param Currency|value-of<Currency>|null $currency
     * @param DisputeListParams\DisputeStage|value-of<DisputeListParams\DisputeStage>|null $disputeStage
     * @param list<DisputeStage|value-of<DisputeStage>>|null $disputeStages
     * @param DisputeListParams\DisputeStatus|value-of<DisputeListParams\DisputeStatus>|null $disputeStatus
     * @param list<DisputeStatus|value-of<DisputeStatus>>|null $disputeStatuses
     * @param SortBy|value-of<SortBy>|null $sortBy
     * @param SortOrder|value-of<SortOrder>|null $sortOrder
     */
    public static function with(
        ?int $amountGte = null,
        ?int $amountLte = null,
        ?array $billingCountry = null,
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        Currency|string|null $currency = null,
        ?string $customerID = null,
        DisputeListParams\DisputeStage|string|null $disputeStage = null,
        ?array $disputeStages = null,
        DisputeListParams\DisputeStatus|string|null $disputeStatus = null,
        ?array $disputeStatuses = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        SortBy|string|null $sortBy = null,
        SortOrder|string|null $sortOrder = null,
    ): self {
        $self = new self;

        null !== $amountGte && $self['amountGte'] = $amountGte;
        null !== $amountLte && $self['amountLte'] = $amountLte;
        null !== $billingCountry && $self['billingCountry'] = $billingCountry;
        null !== $createdAtGte && $self['createdAtGte'] = $createdAtGte;
        null !== $createdAtLte && $self['createdAtLte'] = $createdAtLte;
        null !== $currency && $self['currency'] = $currency;
        null !== $customerID && $self['customerID'] = $customerID;
        null !== $disputeStage && $self['disputeStage'] = $disputeStage;
        null !== $disputeStages && $self['disputeStages'] = $disputeStages;
        null !== $disputeStatus && $self['disputeStatus'] = $disputeStatus;
        null !== $disputeStatuses && $self['disputeStatuses'] = $disputeStatuses;
        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;
        null !== $sortBy && $self['sortBy'] = $sortBy;
        null !== $sortOrder && $self['sortOrder'] = $sortOrder;

        return $self;
    }

    /**
     * Get the disputes with an `amount` that is equal to or more than this value, in the
     * smallest unit of the dispute currency.
     */
    public function withAmountGte(int $amountGte): self
    {
        $self = clone $this;
        $self['amountGte'] = $amountGte;

        return $self;
    }

    /**
     * Get the disputes with an `amount` that is equal to or less than this value, in the
     * smallest unit of the dispute currency.
     */
    public function withAmountLte(int $amountLte): self
    {
        $self = clone $this;
        $self['amountLte'] = $amountLte;

        return $self;
    }

    /**
     * Filter by the billing country of the disputed payment. Each dispute in the list is for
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
     * Filter by the currency of the disputed amount.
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
     * Filter by dispute stage.
     *
     * @param DisputeListParams\DisputeStage|value-of<DisputeListParams\DisputeStage> $disputeStage
     */
    public function withDisputeStage(
        DisputeListParams\DisputeStage|string $disputeStage
    ): self {
        $self = clone $this;
        $self['disputeStage'] = $disputeStage;

        return $self;
    }

    /**
     * Filter by more than one stage. Each dispute in the list has one of these stages.
     * With `dispute_stage`, each dispute must also have that stage.
     *
     * @param list<DisputeStage|value-of<DisputeStage>> $disputeStages
     */
    public function withDisputeStages(array $disputeStages): self
    {
        $self = clone $this;
        $self['disputeStages'] = $disputeStages;

        return $self;
    }

    /**
     * Filter by dispute status.
     *
     * @param DisputeListParams\DisputeStatus|value-of<DisputeListParams\DisputeStatus> $disputeStatus
     */
    public function withDisputeStatus(
        DisputeListParams\DisputeStatus|string $disputeStatus
    ): self {
        $self = clone $this;
        $self['disputeStatus'] = $disputeStatus;

        return $self;
    }

    /**
     * Filter by more than one status. Each dispute in the list has one of these statuses.
     * With `dispute_status`, each dispute must also have that status.
     *
     * @param list<DisputeStatus|value-of<DisputeStatus>> $disputeStatuses
     */
    public function withDisputeStatuses(array $disputeStatuses): self
    {
        $self = clone $this;
        $self['disputeStatuses'] = $disputeStatuses;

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
     * The column that sets the order. The default is `created_at`. With `respond_by`, open
     * disputes are first, then the deadline in the direction of `sort_order`. To show the nearest
     * deadline first, send `sort_order=asc`.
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
     * The sort direction. The default is `desc`.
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
