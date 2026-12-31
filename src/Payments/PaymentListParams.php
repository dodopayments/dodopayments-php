<?php

declare(strict_types=1);

namespace Dodopayments\Payments;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Payments\PaymentListParams\BillingCountry;
use Dodopayments\Payments\PaymentListParams\Currency;
use Dodopayments\Payments\PaymentListParams\SortBy;
use Dodopayments\Payments\PaymentListParams\SortOrder;
use Dodopayments\Payments\PaymentListParams\Status;

/**
 * @see Dodopayments\Services\PaymentsService::list()
 *
 * @phpstan-type PaymentListParamsShape = array{
 *   billingCountry?: list<BillingCountry|value-of<BillingCountry>>|null,
 *   brandID?: string|null,
 *   cardNetwork?: list<string>|null,
 *   createdAtGte?: \DateTimeInterface|null,
 *   createdAtLte?: \DateTimeInterface|null,
 *   currency?: null|Currency|value-of<Currency>,
 *   customerID?: string|null,
 *   hasDispute?: bool|null,
 *   hasRefund?: bool|null,
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 *   paymentMethodType?: list<string>|null,
 *   productID?: string|null,
 *   q?: string|null,
 *   sortBy?: null|SortBy|value-of<SortBy>,
 *   sortOrder?: null|SortOrder|value-of<SortOrder>,
 *   status?: null|Status|value-of<Status>,
 *   statuses?: list<IntentStatus|value-of<IntentStatus>>|null,
 *   subscriptionID?: string|null,
 *   totalAmountGte?: int|null,
 *   totalAmountLte?: int|null,
 *   upsell?: bool|null,
 *   upsellJourneyID?: string|null,
 * }
 */
final class PaymentListParams implements BaseModel
{
    /** @use SdkModel<PaymentListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Filter by the billing country. Each payment in the list has one of these countries.
     *
     * @var list<value-of<BillingCountry>>|null $billingCountry
     */
    #[Optional(list: BillingCountry::class)]
    public ?array $billingCountry;

    /**
     * filter by Brand id.
     */
    #[Optional]
    public ?string $brandID;

    /**
     * Filter by the card network, for example `Visa` or `Mastercard`. The filter ignores
     * the case of letters. Each payment in the list has one of these networks.
     *
     * @var list<string>|null $cardNetwork
     */
    #[Optional(list: 'string')]
    public ?array $cardNetwork;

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
     * With `true`, the list has only the payments with a minimum of one dispute.
     * With `false`, the list has only the payments with no dispute.
     */
    #[Optional]
    public ?bool $hasDispute;

    /**
     * With `true`, the list has only the payments with a minimum of one succeeded refund.
     * With `false`, the list has only the payments with no succeeded refund.
     */
    #[Optional]
    public ?bool $hasRefund;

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
     * Filter by the payment method type, for example `credit`, `apple_pay` or `upi_collect`.
     * Each payment in the list has one of these types.
     *
     * @var list<string>|null $paymentMethodType
     */
    #[Optional(list: 'string')]
    public ?array $paymentMethodType;

    /**
     * Filter by product id.
     */
    #[Optional]
    public ?string $productID;

    /**
     * Find the payments that contain this text in the payment id, the metadata, or the id,
     * name or email of the customer. The text has 3 to 100 characters.
     */
    #[Optional]
    public ?string $q;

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
     * Filter by more than one status. Each payment in the list has one of these statuses.
     * With `status`, each payment must also have that status.
     *
     * @var list<value-of<IntentStatus>>|null $statuses
     */
    #[Optional(list: IntentStatus::class)]
    public ?array $statuses;

    /**
     * Filter by subscription id.
     */
    #[Optional]
    public ?string $subscriptionID;

    /**
     * Get the payments with a `total_amount` that is equal to or more than this value,
     * in the smallest unit of the payment currency.
     */
    #[Optional]
    public ?int $totalAmountGte;

    /**
     * Get the payments with a `total_amount` that is equal to or less than this value,
     * in the smallest unit of the payment currency.
     */
    #[Optional]
    public ?int $totalAmountLte;

    /**
     * With `true`, the list has only the payments of accepted upsell offers.
     * With `false`, the list has only the other payments.
     */
    #[Optional]
    public ?bool $upsell;

    /**
     * Filter by the upsell journey. The list has each payment of its offers, also a failed one.
     * It does not have the first payment of the journey.
     */
    #[Optional]
    public ?string $upsellJourneyID;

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
     * @param list<string>|null $cardNetwork
     * @param Currency|value-of<Currency>|null $currency
     * @param list<string>|null $paymentMethodType
     * @param SortBy|value-of<SortBy>|null $sortBy
     * @param SortOrder|value-of<SortOrder>|null $sortOrder
     * @param Status|value-of<Status>|null $status
     * @param list<IntentStatus|value-of<IntentStatus>>|null $statuses
     */
    public static function with(
        ?array $billingCountry = null,
        ?string $brandID = null,
        ?array $cardNetwork = null,
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        Currency|string|null $currency = null,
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
    ): self {
        $self = new self;

        null !== $billingCountry && $self['billingCountry'] = $billingCountry;
        null !== $brandID && $self['brandID'] = $brandID;
        null !== $cardNetwork && $self['cardNetwork'] = $cardNetwork;
        null !== $createdAtGte && $self['createdAtGte'] = $createdAtGte;
        null !== $createdAtLte && $self['createdAtLte'] = $createdAtLte;
        null !== $currency && $self['currency'] = $currency;
        null !== $customerID && $self['customerID'] = $customerID;
        null !== $hasDispute && $self['hasDispute'] = $hasDispute;
        null !== $hasRefund && $self['hasRefund'] = $hasRefund;
        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;
        null !== $paymentMethodType && $self['paymentMethodType'] = $paymentMethodType;
        null !== $productID && $self['productID'] = $productID;
        null !== $q && $self['q'] = $q;
        null !== $sortBy && $self['sortBy'] = $sortBy;
        null !== $sortOrder && $self['sortOrder'] = $sortOrder;
        null !== $status && $self['status'] = $status;
        null !== $statuses && $self['statuses'] = $statuses;
        null !== $subscriptionID && $self['subscriptionID'] = $subscriptionID;
        null !== $totalAmountGte && $self['totalAmountGte'] = $totalAmountGte;
        null !== $totalAmountLte && $self['totalAmountLte'] = $totalAmountLte;
        null !== $upsell && $self['upsell'] = $upsell;
        null !== $upsellJourneyID && $self['upsellJourneyID'] = $upsellJourneyID;

        return $self;
    }

    /**
     * Filter by the billing country. Each payment in the list has one of these countries.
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
     * filter by Brand id.
     */
    public function withBrandID(string $brandID): self
    {
        $self = clone $this;
        $self['brandID'] = $brandID;

        return $self;
    }

    /**
     * Filter by the card network, for example `Visa` or `Mastercard`. The filter ignores
     * the case of letters. Each payment in the list has one of these networks.
     *
     * @param list<string> $cardNetwork
     */
    public function withCardNetwork(array $cardNetwork): self
    {
        $self = clone $this;
        $self['cardNetwork'] = $cardNetwork;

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
     * With `true`, the list has only the payments with a minimum of one dispute.
     * With `false`, the list has only the payments with no dispute.
     */
    public function withHasDispute(bool $hasDispute): self
    {
        $self = clone $this;
        $self['hasDispute'] = $hasDispute;

        return $self;
    }

    /**
     * With `true`, the list has only the payments with a minimum of one succeeded refund.
     * With `false`, the list has only the payments with no succeeded refund.
     */
    public function withHasRefund(bool $hasRefund): self
    {
        $self = clone $this;
        $self['hasRefund'] = $hasRefund;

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
     * Filter by the payment method type, for example `credit`, `apple_pay` or `upi_collect`.
     * Each payment in the list has one of these types.
     *
     * @param list<string> $paymentMethodType
     */
    public function withPaymentMethodType(array $paymentMethodType): self
    {
        $self = clone $this;
        $self['paymentMethodType'] = $paymentMethodType;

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
     * Find the payments that contain this text in the payment id, the metadata, or the id,
     * name or email of the customer. The text has 3 to 100 characters.
     */
    public function withQ(string $q): self
    {
        $self = clone $this;
        $self['q'] = $q;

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
     * Filter by more than one status. Each payment in the list has one of these statuses.
     * With `status`, each payment must also have that status.
     *
     * @param list<IntentStatus|value-of<IntentStatus>> $statuses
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

    /**
     * Get the payments with a `total_amount` that is equal to or more than this value,
     * in the smallest unit of the payment currency.
     */
    public function withTotalAmountGte(int $totalAmountGte): self
    {
        $self = clone $this;
        $self['totalAmountGte'] = $totalAmountGte;

        return $self;
    }

    /**
     * Get the payments with a `total_amount` that is equal to or less than this value,
     * in the smallest unit of the payment currency.
     */
    public function withTotalAmountLte(int $totalAmountLte): self
    {
        $self = clone $this;
        $self['totalAmountLte'] = $totalAmountLte;

        return $self;
    }

    /**
     * With `true`, the list has only the payments of accepted upsell offers.
     * With `false`, the list has only the other payments.
     */
    public function withUpsell(bool $upsell): self
    {
        $self = clone $this;
        $self['upsell'] = $upsell;

        return $self;
    }

    /**
     * Filter by the upsell journey. The list has each payment of its offers, also a failed one.
     * It does not have the first payment of the journey.
     */
    public function withUpsellJourneyID(string $upsellJourneyID): self
    {
        $self = clone $this;
        $self['upsellJourneyID'] = $upsellJourneyID;

        return $self;
    }
}
