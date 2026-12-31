<?php

declare(strict_types=1);

namespace Dodopayments\Subscriptions;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Subscriptions\SubscriptionListParams\BillingCountry;
use Dodopayments\Subscriptions\SubscriptionListParams\Currency;
use Dodopayments\Subscriptions\SubscriptionListParams\PaymentFrequencyInterval;
use Dodopayments\Subscriptions\SubscriptionListParams\SortBy;
use Dodopayments\Subscriptions\SubscriptionListParams\SortOrder;
use Dodopayments\Subscriptions\SubscriptionListParams\Status;

/**
 * @see Dodopayments\Services\SubscriptionsService::list()
 *
 * @phpstan-type SubscriptionListParamsShape = array{
 *   billingCountry?: list<BillingCountry|value-of<BillingCountry>>|null,
 *   brandID?: string|null,
 *   cancelAtNextBillingDate?: bool|null,
 *   createdAtGte?: \DateTimeInterface|null,
 *   createdAtLte?: \DateTimeInterface|null,
 *   currency?: null|Currency|value-of<Currency>,
 *   customerID?: string|null,
 *   inTrial?: bool|null,
 *   locale?: string|null,
 *   nextBillingDateGte?: \DateTimeInterface|null,
 *   nextBillingDateLte?: \DateTimeInterface|null,
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 *   paymentFrequencyInterval?: list<PaymentFrequencyInterval|value-of<PaymentFrequencyInterval>>|null,
 *   productID?: string|null,
 *   q?: string|null,
 *   recurringPreTaxAmountGte?: int|null,
 *   recurringPreTaxAmountLte?: int|null,
 *   sortBy?: null|SortBy|value-of<SortBy>,
 *   sortOrder?: null|SortOrder|value-of<SortOrder>,
 *   status?: null|Status|value-of<Status>,
 *   statuses?: list<SubscriptionStatus|value-of<SubscriptionStatus>>|null,
 * }
 */
final class SubscriptionListParams implements BaseModel
{
    /** @use SdkModel<SubscriptionListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Filter by the billing country. Each subscription in the list has one of these countries.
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
     * Filter by cancel_at_next_billing_date (subscriptions scheduled for cancellation).
     */
    #[Optional]
    public ?bool $cancelAtNextBillingDate;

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
     * Filter by the trial. `true` gives the subscriptions with a trial that runs now: `status`
     * is `active` and `trial_end` is after the current time. `false` gives all other
     * subscriptions. For a business with a very large number of subscriptions, `false` can use
     * all of the time of a list query. Then add a filter, for example `created_at_gte`.
     */
    #[Optional]
    public ?bool $inTrial;

    /**
     * Shows the translated name, description and unit of the catalog entities in this
     * locale. The value must be a code from `GET /locales`, for example `fr`.
     * A field with no translation, an unknown code, or no code shows the base text.
     *
     * Do not send a text from a localized response back in a create or update request.
     * The base text then changes to the translated text.
     */
    #[Optional]
    public ?string $locale;

    /**
     * Get the subscriptions with a next billing date at or after this time.
     */
    #[Optional]
    public ?\DateTimeInterface $nextBillingDateGte;

    /**
     * Get the subscriptions with a next billing date at or before this time.
     */
    #[Optional]
    public ?\DateTimeInterface $nextBillingDateLte;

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
     * Filter by the payment interval, for example `Month` or `Year`. Each subscription in
     * the list has one of these intervals.
     *
     * @var list<value-of<PaymentFrequencyInterval>>|null $paymentFrequencyInterval
     */
    #[Optional(list: PaymentFrequencyInterval::class)]
    public ?array $paymentFrequencyInterval;

    /**
     * Filter by product id.
     */
    #[Optional]
    public ?string $productID;

    /**
     * Find the subscriptions that contain this text in the subscription id, the metadata, or
     * the id, name or email of the customer. The text has 3 to 100 characters.
     */
    #[Optional]
    public ?string $q;

    /**
     * Get the subscriptions with a `recurring_pre_tax_amount` that is equal to or more than
     * this value, in the smallest unit of the subscription currency.
     */
    #[Optional]
    public ?int $recurringPreTaxAmountGte;

    /**
     * Get the subscriptions with a `recurring_pre_tax_amount` that is equal to or less than
     * this value, in the smallest unit of the subscription currency.
     */
    #[Optional]
    public ?int $recurringPreTaxAmountLte;

    /**
     * The field that sets the order of the list. The default is `created_at`.
     * `amount` compares `recurring_pre_tax_amount`, and it needs a `currency` filter.
     * Subscriptions with the same value are in `created_at` order, then in
     * `subscription_id` order. These orders also follow `sort_order`.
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
     * Filter by more than one status. Each subscription in the list has one of these
     * statuses. With `status`, each subscription must also have that status.
     *
     * @var list<value-of<SubscriptionStatus>>|null $statuses
     */
    #[Optional(list: SubscriptionStatus::class)]
    public ?array $statuses;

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
     * @param list<PaymentFrequencyInterval|value-of<PaymentFrequencyInterval>>|null $paymentFrequencyInterval
     * @param SortBy|value-of<SortBy>|null $sortBy
     * @param SortOrder|value-of<SortOrder>|null $sortOrder
     * @param Status|value-of<Status>|null $status
     * @param list<SubscriptionStatus|value-of<SubscriptionStatus>>|null $statuses
     */
    public static function with(
        ?array $billingCountry = null,
        ?string $brandID = null,
        ?bool $cancelAtNextBillingDate = null,
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        Currency|string|null $currency = null,
        ?string $customerID = null,
        ?bool $inTrial = null,
        ?string $locale = null,
        ?\DateTimeInterface $nextBillingDateGte = null,
        ?\DateTimeInterface $nextBillingDateLte = null,
        ?int $pageNumber = null,
        ?int $pageSize = null,
        ?array $paymentFrequencyInterval = null,
        ?string $productID = null,
        ?string $q = null,
        ?int $recurringPreTaxAmountGte = null,
        ?int $recurringPreTaxAmountLte = null,
        SortBy|string|null $sortBy = null,
        SortOrder|string|null $sortOrder = null,
        Status|string|null $status = null,
        ?array $statuses = null,
    ): self {
        $self = new self;

        null !== $billingCountry && $self['billingCountry'] = $billingCountry;
        null !== $brandID && $self['brandID'] = $brandID;
        null !== $cancelAtNextBillingDate && $self['cancelAtNextBillingDate'] = $cancelAtNextBillingDate;
        null !== $createdAtGte && $self['createdAtGte'] = $createdAtGte;
        null !== $createdAtLte && $self['createdAtLte'] = $createdAtLte;
        null !== $currency && $self['currency'] = $currency;
        null !== $customerID && $self['customerID'] = $customerID;
        null !== $inTrial && $self['inTrial'] = $inTrial;
        null !== $locale && $self['locale'] = $locale;
        null !== $nextBillingDateGte && $self['nextBillingDateGte'] = $nextBillingDateGte;
        null !== $nextBillingDateLte && $self['nextBillingDateLte'] = $nextBillingDateLte;
        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;
        null !== $paymentFrequencyInterval && $self['paymentFrequencyInterval'] = $paymentFrequencyInterval;
        null !== $productID && $self['productID'] = $productID;
        null !== $q && $self['q'] = $q;
        null !== $recurringPreTaxAmountGte && $self['recurringPreTaxAmountGte'] = $recurringPreTaxAmountGte;
        null !== $recurringPreTaxAmountLte && $self['recurringPreTaxAmountLte'] = $recurringPreTaxAmountLte;
        null !== $sortBy && $self['sortBy'] = $sortBy;
        null !== $sortOrder && $self['sortOrder'] = $sortOrder;
        null !== $status && $self['status'] = $status;
        null !== $statuses && $self['statuses'] = $statuses;

        return $self;
    }

    /**
     * Filter by the billing country. Each subscription in the list has one of these countries.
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
     * Filter by cancel_at_next_billing_date (subscriptions scheduled for cancellation).
     */
    public function withCancelAtNextBillingDate(
        bool $cancelAtNextBillingDate
    ): self {
        $self = clone $this;
        $self['cancelAtNextBillingDate'] = $cancelAtNextBillingDate;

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
     * Filter by the trial. `true` gives the subscriptions with a trial that runs now: `status`
     * is `active` and `trial_end` is after the current time. `false` gives all other
     * subscriptions. For a business with a very large number of subscriptions, `false` can use
     * all of the time of a list query. Then add a filter, for example `created_at_gte`.
     */
    public function withInTrial(bool $inTrial): self
    {
        $self = clone $this;
        $self['inTrial'] = $inTrial;

        return $self;
    }

    /**
     * Shows the translated name, description and unit of the catalog entities in this
     * locale. The value must be a code from `GET /locales`, for example `fr`.
     * A field with no translation, an unknown code, or no code shows the base text.
     *
     * Do not send a text from a localized response back in a create or update request.
     * The base text then changes to the translated text.
     */
    public function withLocale(string $locale): self
    {
        $self = clone $this;
        $self['locale'] = $locale;

        return $self;
    }

    /**
     * Get the subscriptions with a next billing date at or after this time.
     */
    public function withNextBillingDateGte(
        \DateTimeInterface $nextBillingDateGte
    ): self {
        $self = clone $this;
        $self['nextBillingDateGte'] = $nextBillingDateGte;

        return $self;
    }

    /**
     * Get the subscriptions with a next billing date at or before this time.
     */
    public function withNextBillingDateLte(
        \DateTimeInterface $nextBillingDateLte
    ): self {
        $self = clone $this;
        $self['nextBillingDateLte'] = $nextBillingDateLte;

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
     * Filter by the payment interval, for example `Month` or `Year`. Each subscription in
     * the list has one of these intervals.
     *
     * @param list<PaymentFrequencyInterval|value-of<PaymentFrequencyInterval>> $paymentFrequencyInterval
     */
    public function withPaymentFrequencyInterval(
        array $paymentFrequencyInterval
    ): self {
        $self = clone $this;
        $self['paymentFrequencyInterval'] = $paymentFrequencyInterval;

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
     * Find the subscriptions that contain this text in the subscription id, the metadata, or
     * the id, name or email of the customer. The text has 3 to 100 characters.
     */
    public function withQ(string $q): self
    {
        $self = clone $this;
        $self['q'] = $q;

        return $self;
    }

    /**
     * Get the subscriptions with a `recurring_pre_tax_amount` that is equal to or more than
     * this value, in the smallest unit of the subscription currency.
     */
    public function withRecurringPreTaxAmountGte(
        int $recurringPreTaxAmountGte
    ): self {
        $self = clone $this;
        $self['recurringPreTaxAmountGte'] = $recurringPreTaxAmountGte;

        return $self;
    }

    /**
     * Get the subscriptions with a `recurring_pre_tax_amount` that is equal to or less than
     * this value, in the smallest unit of the subscription currency.
     */
    public function withRecurringPreTaxAmountLte(
        int $recurringPreTaxAmountLte
    ): self {
        $self = clone $this;
        $self['recurringPreTaxAmountLte'] = $recurringPreTaxAmountLte;

        return $self;
    }

    /**
     * The field that sets the order of the list. The default is `created_at`.
     * `amount` compares `recurring_pre_tax_amount`, and it needs a `currency` filter.
     * Subscriptions with the same value are in `created_at` order, then in
     * `subscription_id` order. These orders also follow `sort_order`.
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
     * Filter by more than one status. Each subscription in the list has one of these
     * statuses. With `status`, each subscription must also have that status.
     *
     * @param list<SubscriptionStatus|value-of<SubscriptionStatus>> $statuses
     */
    public function withStatuses(array $statuses): self
    {
        $self = clone $this;
        $self['statuses'] = $statuses;

        return $self;
    }
}
