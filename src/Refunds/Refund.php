<?php

declare(strict_types=1);

namespace Dodopayments\Refunds;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\FeeAmount;
use Dodopayments\Misc\MetadataItem;
use Dodopayments\Payments\CustomerLimitedDetails;

/**
 * @phpstan-import-type MetadataItemVariants from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type CustomerLimitedDetailsShape from \Dodopayments\Payments\CustomerLimitedDetails
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type FeeAmountShape from \Dodopayments\Misc\FeeAmount
 *
 * @phpstan-type RefundShape = array{
 *   brandID: string,
 *   businessID: string,
 *   createdAt: \DateTimeInterface,
 *   customer: CustomerLimitedDetails|CustomerLimitedDetailsShape,
 *   isPartial: bool,
 *   isRefundedByEthoca: bool,
 *   metadata: array<string,MetadataItemShape>,
 *   paymentID: string,
 *   refundID: string,
 *   status: RefundStatus|value-of<RefundStatus>,
 *   amount?: int|null,
 *   currency?: null|Currency|value-of<Currency>,
 *   fee?: null|FeeAmount|FeeAmountShape,
 *   networkReference?: string|null,
 *   networkReferenceType?: null|RefundNetworkReferenceType|value-of<RefundNetworkReferenceType>,
 *   networkReferenceUpdatedAt?: \DateTimeInterface|null,
 *   reason?: string|null,
 * }
 */
final class Refund implements BaseModel
{
    /** @use SdkModel<RefundShape> */
    use SdkModel;

    /**
     * Brand id this refund belongs to.
     */
    #[Required('brand_id')]
    public string $brandID;

    /**
     * The unique identifier of the business issuing the refund.
     */
    #[Required('business_id')]
    public string $businessID;

    /**
     * The timestamp of when the refund was created in UTC.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Details about the customer for this refund (from the associated payment).
     */
    #[Required]
    public CustomerLimitedDetails $customer;

    /**
     * If true the refund is a partial refund.
     */
    #[Required('is_partial')]
    public bool $isPartial;

    /**
     * True when Dodo Payments made this refund automatically because of an Ethoca alert on
     * the payment. An Ethoca alert refund is always a full refund.
     */
    #[Required('is_refunded_by_ethoca')]
    public bool $isRefundedByEthoca;

    /**
     * Additional metadata stored with the refund.
     *
     * @var array<string,MetadataItemVariants> $metadata
     */
    #[Required(map: MetadataItem::class)]
    public array $metadata;

    /**
     * The unique identifier of the payment associated with the refund.
     */
    #[Required('payment_id')]
    public string $paymentID;

    /**
     * The unique identifier of the refund.
     */
    #[Required('refund_id')]
    public string $refundID;

    /**
     * The current status of the refund.
     *
     * @var value-of<RefundStatus> $status
     */
    #[Required(enum: RefundStatus::class)]
    public string $status;

    /**
     * The refunded amount.
     */
    #[Optional(nullable: true)]
    public ?int $amount;

    /**
     * The currency of the refund, represented as an ISO 4217 currency code.
     *
     * @var value-of<Currency>|null $currency
     */
    #[Optional(enum: Currency::class, nullable: true)]
    public ?string $currency;

    /**
     * Dodo's fee for this refund, net of reversals. It changes when the refund fails. Null when
     * no fee applies.
     */
    #[Optional(nullable: true)]
    public ?FeeAmount $fee;

    /**
     * The reference number that the card network or the bank gives to the refund. The customer
     * can give this number to their bank to trace the refund. It is null until the reference is
     * available.
     */
    #[Optional('network_reference', nullable: true)]
    public ?string $networkReference;

    /**
     * The kind of `network_reference`: ARN, STAN or RRN.
     *
     * @var value-of<RefundNetworkReferenceType>|null $networkReferenceType
     */
    #[Optional(
        'network_reference_type',
        enum: RefundNetworkReferenceType::class,
        nullable: true,
    )]
    public ?string $networkReferenceType;

    /**
     * The time in UTC when `network_reference` became available. It is null when the
     * reference is not available, or when it became available before this field existed.
     */
    #[Optional('network_reference_updated_at', nullable: true)]
    public ?\DateTimeInterface $networkReferenceUpdatedAt;

    /**
     * The reason provided for the refund, if any. Optional.
     */
    #[Optional(nullable: true)]
    public ?string $reason;

    /**
     * `new Refund()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Refund::with(
     *   brandID: ...,
     *   businessID: ...,
     *   createdAt: ...,
     *   customer: ...,
     *   isPartial: ...,
     *   isRefundedByEthoca: ...,
     *   metadata: ...,
     *   paymentID: ...,
     *   refundID: ...,
     *   status: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Refund)
     *   ->withBrandID(...)
     *   ->withBusinessID(...)
     *   ->withCreatedAt(...)
     *   ->withCustomer(...)
     *   ->withIsPartial(...)
     *   ->withIsRefundedByEthoca(...)
     *   ->withMetadata(...)
     *   ->withPaymentID(...)
     *   ->withRefundID(...)
     *   ->withStatus(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param CustomerLimitedDetails|CustomerLimitedDetailsShape $customer
     * @param array<string,MetadataItemShape> $metadata
     * @param RefundStatus|value-of<RefundStatus> $status
     * @param Currency|value-of<Currency>|null $currency
     * @param FeeAmount|FeeAmountShape|null $fee
     * @param RefundNetworkReferenceType|value-of<RefundNetworkReferenceType>|null $networkReferenceType
     */
    public static function with(
        string $brandID,
        string $businessID,
        \DateTimeInterface $createdAt,
        CustomerLimitedDetails|array $customer,
        bool $isPartial,
        bool $isRefundedByEthoca,
        array $metadata,
        string $paymentID,
        string $refundID,
        RefundStatus|string $status,
        ?int $amount = null,
        Currency|string|null $currency = null,
        FeeAmount|array|null $fee = null,
        ?string $networkReference = null,
        RefundNetworkReferenceType|string|null $networkReferenceType = null,
        ?\DateTimeInterface $networkReferenceUpdatedAt = null,
        ?string $reason = null,
    ): self {
        $self = new self;

        $self['brandID'] = $brandID;
        $self['businessID'] = $businessID;
        $self['createdAt'] = $createdAt;
        $self['customer'] = $customer;
        $self['isPartial'] = $isPartial;
        $self['isRefundedByEthoca'] = $isRefundedByEthoca;
        $self['metadata'] = $metadata;
        $self['paymentID'] = $paymentID;
        $self['refundID'] = $refundID;
        $self['status'] = $status;

        null !== $amount && $self['amount'] = $amount;
        null !== $currency && $self['currency'] = $currency;
        null !== $fee && $self['fee'] = $fee;
        null !== $networkReference && $self['networkReference'] = $networkReference;
        null !== $networkReferenceType && $self['networkReferenceType'] = $networkReferenceType;
        null !== $networkReferenceUpdatedAt && $self['networkReferenceUpdatedAt'] = $networkReferenceUpdatedAt;
        null !== $reason && $self['reason'] = $reason;

        return $self;
    }

    /**
     * Brand id this refund belongs to.
     */
    public function withBrandID(string $brandID): self
    {
        $self = clone $this;
        $self['brandID'] = $brandID;

        return $self;
    }

    /**
     * The unique identifier of the business issuing the refund.
     */
    public function withBusinessID(string $businessID): self
    {
        $self = clone $this;
        $self['businessID'] = $businessID;

        return $self;
    }

    /**
     * The timestamp of when the refund was created in UTC.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Details about the customer for this refund (from the associated payment).
     *
     * @param CustomerLimitedDetails|CustomerLimitedDetailsShape $customer
     */
    public function withCustomer(CustomerLimitedDetails|array $customer): self
    {
        $self = clone $this;
        $self['customer'] = $customer;

        return $self;
    }

    /**
     * If true the refund is a partial refund.
     */
    public function withIsPartial(bool $isPartial): self
    {
        $self = clone $this;
        $self['isPartial'] = $isPartial;

        return $self;
    }

    /**
     * True when Dodo Payments made this refund automatically because of an Ethoca alert on
     * the payment. An Ethoca alert refund is always a full refund.
     */
    public function withIsRefundedByEthoca(bool $isRefundedByEthoca): self
    {
        $self = clone $this;
        $self['isRefundedByEthoca'] = $isRefundedByEthoca;

        return $self;
    }

    /**
     * Additional metadata stored with the refund.
     *
     * @param array<string,MetadataItemShape> $metadata
     */
    public function withMetadata(array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * The unique identifier of the payment associated with the refund.
     */
    public function withPaymentID(string $paymentID): self
    {
        $self = clone $this;
        $self['paymentID'] = $paymentID;

        return $self;
    }

    /**
     * The unique identifier of the refund.
     */
    public function withRefundID(string $refundID): self
    {
        $self = clone $this;
        $self['refundID'] = $refundID;

        return $self;
    }

    /**
     * The current status of the refund.
     *
     * @param RefundStatus|value-of<RefundStatus> $status
     */
    public function withStatus(RefundStatus|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * The refunded amount.
     */
    public function withAmount(?int $amount): self
    {
        $self = clone $this;
        $self['amount'] = $amount;

        return $self;
    }

    /**
     * The currency of the refund, represented as an ISO 4217 currency code.
     *
     * @param Currency|value-of<Currency>|null $currency
     */
    public function withCurrency(Currency|string|null $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }

    /**
     * Dodo's fee for this refund, net of reversals. It changes when the refund fails. Null when
     * no fee applies.
     *
     * @param FeeAmount|FeeAmountShape|null $fee
     */
    public function withFee(FeeAmount|array|null $fee): self
    {
        $self = clone $this;
        $self['fee'] = $fee;

        return $self;
    }

    /**
     * The reference number that the card network or the bank gives to the refund. The customer
     * can give this number to their bank to trace the refund. It is null until the reference is
     * available.
     */
    public function withNetworkReference(?string $networkReference): self
    {
        $self = clone $this;
        $self['networkReference'] = $networkReference;

        return $self;
    }

    /**
     * The kind of `network_reference`: ARN, STAN or RRN.
     *
     * @param RefundNetworkReferenceType|value-of<RefundNetworkReferenceType>|null $networkReferenceType
     */
    public function withNetworkReferenceType(
        RefundNetworkReferenceType|string|null $networkReferenceType
    ): self {
        $self = clone $this;
        $self['networkReferenceType'] = $networkReferenceType;

        return $self;
    }

    /**
     * The time in UTC when `network_reference` became available. It is null when the
     * reference is not available, or when it became available before this field existed.
     */
    public function withNetworkReferenceUpdatedAt(
        ?\DateTimeInterface $networkReferenceUpdatedAt
    ): self {
        $self = clone $this;
        $self['networkReferenceUpdatedAt'] = $networkReferenceUpdatedAt;

        return $self;
    }

    /**
     * The reason provided for the refund, if any. Optional.
     */
    public function withReason(?string $reason): self
    {
        $self = clone $this;
        $self['reason'] = $reason;

        return $self;
    }
}
