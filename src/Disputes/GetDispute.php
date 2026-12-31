<?php

declare(strict_types=1);

namespace Dodopayments\Disputes;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Disputes\GetDispute\PaymentProvider;
use Dodopayments\Misc\FeeAmount;
use Dodopayments\Payments\AcceptedPolicy;
use Dodopayments\Payments\CustomerLimitedDetails;

/**
 * @phpstan-import-type AcceptedPolicyShape from \Dodopayments\Payments\AcceptedPolicy
 * @phpstan-import-type CustomerLimitedDetailsShape from \Dodopayments\Payments\CustomerLimitedDetails
 * @phpstan-import-type FeeAmountShape from \Dodopayments\Misc\FeeAmount
 *
 * @phpstan-type GetDisputeShape = array{
 *   acceptedPolicies: list<AcceptedPolicy|AcceptedPolicyShape>,
 *   amount: string,
 *   brandID: string,
 *   businessID: string,
 *   createdAt: \DateTimeInterface,
 *   currency: string,
 *   customer: CustomerLimitedDetails|CustomerLimitedDetailsShape,
 *   disputeID: string,
 *   disputeStage: DisputeStage|value-of<DisputeStage>,
 *   disputeStatus: DisputeStatus|value-of<DisputeStatus>,
 *   paymentID: string,
 *   paymentProvider: PaymentProvider|value-of<PaymentProvider>,
 *   respondBy: \DateTimeInterface,
 *   draftUpdatedAt?: \DateTimeInterface|null,
 *   fee?: null|FeeAmount|FeeAmountShape,
 *   isResolvedByRdr?: bool|null,
 *   network?: string|null,
 *   networkReasonCode?: string|null,
 *   reason?: string|null,
 *   reasonTitle?: string|null,
 *   remarks?: string|null,
 *   termsAcceptedAt?: \DateTimeInterface|null,
 * }
 */
final class GetDispute implements BaseModel
{
    /** @use SdkModel<GetDisputeShape> */
    use SdkModel;

    /**
     * The policy links that the customer accepted, one item for each brand.
     *
     * @var list<AcceptedPolicy> $acceptedPolicies
     */
    #[Required('accepted_policies', list: AcceptedPolicy::class)]
    public array $acceptedPolicies;

    /**
     * The amount involved in the dispute, represented as a string to accommodate precision.
     */
    #[Required]
    public string $amount;

    /**
     * Brand id this dispute belongs to.
     */
    #[Required('brand_id')]
    public string $brandID;

    /**
     * The unique identifier of the business involved in the dispute.
     */
    #[Required('business_id')]
    public string $businessID;

    /**
     * The timestamp of when the dispute was created, in UTC.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The currency of the disputed amount, represented as an ISO 4217 currency code.
     */
    #[Required]
    public string $currency;

    /**
     * The customer who filed the dispute.
     */
    #[Required]
    public CustomerLimitedDetails $customer;

    /**
     * The unique identifier of the dispute.
     */
    #[Required('dispute_id')]
    public string $disputeID;

    /**
     * The current stage of the dispute process.
     *
     * @var value-of<DisputeStage> $disputeStage
     */
    #[Required('dispute_stage', enum: DisputeStage::class)]
    public string $disputeStage;

    /**
     * The current status of the dispute.
     *
     * @var value-of<DisputeStatus> $disputeStatus
     */
    #[Required('dispute_status', enum: DisputeStatus::class)]
    public string $disputeStatus;

    /**
     * The unique identifier of the payment associated with the dispute.
     */
    #[Required('payment_id')]
    public string $paymentID;

    /**
     * Which processor handled the underlying payment. `stripe` / `adyen` for
     * BYOP routes (the merchant's own payment connector); `dodo` for
     * everything Dodo processed itself.
     *
     * @var value-of<PaymentProvider> $paymentProvider
     */
    #[Required('payment_provider', enum: PaymentProvider::class)]
    public string $paymentProvider;

    /**
     * The time by which the merchant must respond to the dispute, in UTC. An open dispute that
     * has no response by this time is accepted.
     */
    #[Required('respond_by')]
    public \DateTimeInterface $respondBy;

    /**
     * The last save of the draft evidence of the merchant. Null when the dispute has no draft.
     */
    #[Optional('draft_updated_at', nullable: true)]
    public ?\DateTimeInterface $draftUpdatedAt;

    /**
     * Dodo's fee for this dispute, net of reversals. It changes when the dispute is resolved
     * through Visa RDR. Null when no fee applies.
     */
    #[Optional(nullable: true)]
    public ?FeeAmount $fee;

    /**
     * Whether the dispute was resolved by Rapid Dispute Resolution.
     */
    #[Optional('is_resolved_by_rdr', nullable: true)]
    public ?bool $isResolvedByRdr;

    /**
     * The card network that has the reason code in its code list, for example `visa` or `upi`.
     * If no list has the code, this is the network of the payment.
     */
    #[Optional(nullable: true)]
    public ?string $network;

    /**
     * The reason code that the card network gave to the dispute, for example `10.4`.
     */
    #[Optional('network_reason_code', nullable: true)]
    public ?string $networkReasonCode;

    /**
     * Reason for the dispute.
     */
    #[Optional(nullable: true)]
    public ?string $reason;

    /**
     * A short name for the dispute reason, for example "Fraud: card-absent transaction".
     */
    #[Optional('reason_title', nullable: true)]
    public ?string $reasonTitle;

    /**
     * Remarks.
     */
    #[Optional(nullable: true)]
    public ?string $remarks;

    /**
     * The time when the customer accepted the policy links of the merchant at checkout. For a
     * payment of a subscription, this is the acceptance of the first payment. Null when the
     * customer accepted no policy links.
     */
    #[Optional('terms_accepted_at', nullable: true)]
    public ?\DateTimeInterface $termsAcceptedAt;

    /**
     * `new GetDispute()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * GetDispute::with(
     *   acceptedPolicies: ...,
     *   amount: ...,
     *   brandID: ...,
     *   businessID: ...,
     *   createdAt: ...,
     *   currency: ...,
     *   customer: ...,
     *   disputeID: ...,
     *   disputeStage: ...,
     *   disputeStatus: ...,
     *   paymentID: ...,
     *   paymentProvider: ...,
     *   respondBy: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new GetDispute)
     *   ->withAcceptedPolicies(...)
     *   ->withAmount(...)
     *   ->withBrandID(...)
     *   ->withBusinessID(...)
     *   ->withCreatedAt(...)
     *   ->withCurrency(...)
     *   ->withCustomer(...)
     *   ->withDisputeID(...)
     *   ->withDisputeStage(...)
     *   ->withDisputeStatus(...)
     *   ->withPaymentID(...)
     *   ->withPaymentProvider(...)
     *   ->withRespondBy(...)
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
     * @param list<AcceptedPolicy|AcceptedPolicyShape> $acceptedPolicies
     * @param CustomerLimitedDetails|CustomerLimitedDetailsShape $customer
     * @param DisputeStage|value-of<DisputeStage> $disputeStage
     * @param DisputeStatus|value-of<DisputeStatus> $disputeStatus
     * @param PaymentProvider|value-of<PaymentProvider> $paymentProvider
     * @param FeeAmount|FeeAmountShape|null $fee
     */
    public static function with(
        array $acceptedPolicies,
        string $amount,
        string $brandID,
        string $businessID,
        \DateTimeInterface $createdAt,
        string $currency,
        CustomerLimitedDetails|array $customer,
        string $disputeID,
        DisputeStage|string $disputeStage,
        DisputeStatus|string $disputeStatus,
        string $paymentID,
        PaymentProvider|string $paymentProvider,
        \DateTimeInterface $respondBy,
        ?\DateTimeInterface $draftUpdatedAt = null,
        FeeAmount|array|null $fee = null,
        ?bool $isResolvedByRdr = null,
        ?string $network = null,
        ?string $networkReasonCode = null,
        ?string $reason = null,
        ?string $reasonTitle = null,
        ?string $remarks = null,
        ?\DateTimeInterface $termsAcceptedAt = null,
    ): self {
        $self = new self;

        $self['acceptedPolicies'] = $acceptedPolicies;
        $self['amount'] = $amount;
        $self['brandID'] = $brandID;
        $self['businessID'] = $businessID;
        $self['createdAt'] = $createdAt;
        $self['currency'] = $currency;
        $self['customer'] = $customer;
        $self['disputeID'] = $disputeID;
        $self['disputeStage'] = $disputeStage;
        $self['disputeStatus'] = $disputeStatus;
        $self['paymentID'] = $paymentID;
        $self['paymentProvider'] = $paymentProvider;
        $self['respondBy'] = $respondBy;

        null !== $draftUpdatedAt && $self['draftUpdatedAt'] = $draftUpdatedAt;
        null !== $fee && $self['fee'] = $fee;
        null !== $isResolvedByRdr && $self['isResolvedByRdr'] = $isResolvedByRdr;
        null !== $network && $self['network'] = $network;
        null !== $networkReasonCode && $self['networkReasonCode'] = $networkReasonCode;
        null !== $reason && $self['reason'] = $reason;
        null !== $reasonTitle && $self['reasonTitle'] = $reasonTitle;
        null !== $remarks && $self['remarks'] = $remarks;
        null !== $termsAcceptedAt && $self['termsAcceptedAt'] = $termsAcceptedAt;

        return $self;
    }

    /**
     * The policy links that the customer accepted, one item for each brand.
     *
     * @param list<AcceptedPolicy|AcceptedPolicyShape> $acceptedPolicies
     */
    public function withAcceptedPolicies(array $acceptedPolicies): self
    {
        $self = clone $this;
        $self['acceptedPolicies'] = $acceptedPolicies;

        return $self;
    }

    /**
     * The amount involved in the dispute, represented as a string to accommodate precision.
     */
    public function withAmount(string $amount): self
    {
        $self = clone $this;
        $self['amount'] = $amount;

        return $self;
    }

    /**
     * Brand id this dispute belongs to.
     */
    public function withBrandID(string $brandID): self
    {
        $self = clone $this;
        $self['brandID'] = $brandID;

        return $self;
    }

    /**
     * The unique identifier of the business involved in the dispute.
     */
    public function withBusinessID(string $businessID): self
    {
        $self = clone $this;
        $self['businessID'] = $businessID;

        return $self;
    }

    /**
     * The timestamp of when the dispute was created, in UTC.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The currency of the disputed amount, represented as an ISO 4217 currency code.
     */
    public function withCurrency(string $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }

    /**
     * The customer who filed the dispute.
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
     * The unique identifier of the dispute.
     */
    public function withDisputeID(string $disputeID): self
    {
        $self = clone $this;
        $self['disputeID'] = $disputeID;

        return $self;
    }

    /**
     * The current stage of the dispute process.
     *
     * @param DisputeStage|value-of<DisputeStage> $disputeStage
     */
    public function withDisputeStage(DisputeStage|string $disputeStage): self
    {
        $self = clone $this;
        $self['disputeStage'] = $disputeStage;

        return $self;
    }

    /**
     * The current status of the dispute.
     *
     * @param DisputeStatus|value-of<DisputeStatus> $disputeStatus
     */
    public function withDisputeStatus(DisputeStatus|string $disputeStatus): self
    {
        $self = clone $this;
        $self['disputeStatus'] = $disputeStatus;

        return $self;
    }

    /**
     * The unique identifier of the payment associated with the dispute.
     */
    public function withPaymentID(string $paymentID): self
    {
        $self = clone $this;
        $self['paymentID'] = $paymentID;

        return $self;
    }

    /**
     * Which processor handled the underlying payment. `stripe` / `adyen` for
     * BYOP routes (the merchant's own payment connector); `dodo` for
     * everything Dodo processed itself.
     *
     * @param PaymentProvider|value-of<PaymentProvider> $paymentProvider
     */
    public function withPaymentProvider(
        PaymentProvider|string $paymentProvider
    ): self {
        $self = clone $this;
        $self['paymentProvider'] = $paymentProvider;

        return $self;
    }

    /**
     * The time by which the merchant must respond to the dispute, in UTC. An open dispute that
     * has no response by this time is accepted.
     */
    public function withRespondBy(\DateTimeInterface $respondBy): self
    {
        $self = clone $this;
        $self['respondBy'] = $respondBy;

        return $self;
    }

    /**
     * The last save of the draft evidence of the merchant. Null when the dispute has no draft.
     */
    public function withDraftUpdatedAt(
        ?\DateTimeInterface $draftUpdatedAt
    ): self {
        $self = clone $this;
        $self['draftUpdatedAt'] = $draftUpdatedAt;

        return $self;
    }

    /**
     * Dodo's fee for this dispute, net of reversals. It changes when the dispute is resolved
     * through Visa RDR. Null when no fee applies.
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
     * Whether the dispute was resolved by Rapid Dispute Resolution.
     */
    public function withIsResolvedByRdr(?bool $isResolvedByRdr): self
    {
        $self = clone $this;
        $self['isResolvedByRdr'] = $isResolvedByRdr;

        return $self;
    }

    /**
     * The card network that has the reason code in its code list, for example `visa` or `upi`.
     * If no list has the code, this is the network of the payment.
     */
    public function withNetwork(?string $network): self
    {
        $self = clone $this;
        $self['network'] = $network;

        return $self;
    }

    /**
     * The reason code that the card network gave to the dispute, for example `10.4`.
     */
    public function withNetworkReasonCode(?string $networkReasonCode): self
    {
        $self = clone $this;
        $self['networkReasonCode'] = $networkReasonCode;

        return $self;
    }

    /**
     * Reason for the dispute.
     */
    public function withReason(?string $reason): self
    {
        $self = clone $this;
        $self['reason'] = $reason;

        return $self;
    }

    /**
     * A short name for the dispute reason, for example "Fraud: card-absent transaction".
     */
    public function withReasonTitle(?string $reasonTitle): self
    {
        $self = clone $this;
        $self['reasonTitle'] = $reasonTitle;

        return $self;
    }

    /**
     * Remarks.
     */
    public function withRemarks(?string $remarks): self
    {
        $self = clone $this;
        $self['remarks'] = $remarks;

        return $self;
    }

    /**
     * The time when the customer accepted the policy links of the merchant at checkout. For a
     * payment of a subscription, this is the acceptance of the first payment. Null when the
     * customer accepted no policy links.
     */
    public function withTermsAcceptedAt(
        ?\DateTimeInterface $termsAcceptedAt
    ): self {
        $self = clone $this;
        $self['termsAcceptedAt'] = $termsAcceptedAt;

        return $self;
    }
}
