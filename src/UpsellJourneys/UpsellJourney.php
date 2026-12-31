<?php

declare(strict_types=1);

namespace Dodopayments\UpsellJourneys;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The journey that one first payment started, for the merchant.
 *
 * @phpstan-import-type UpsellJourneyStepShape from \Dodopayments\UpsellJourneys\UpsellJourneyStep
 *
 * @phpstan-type UpsellJourneyShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   customerID: string,
 *   expiresAt: \DateTimeInterface,
 *   firstPaymentID: string,
 *   funnelID: string,
 *   status: UpsellJourneyStatus|value-of<UpsellJourneyStatus>,
 *   steps: list<UpsellJourneyStep|UpsellJourneyStepShape>,
 *   versionNo: int,
 * }
 */
final class UpsellJourney implements BaseModel
{
    /** @use SdkModel<UpsellJourneyShape> */
    use SdkModel;

    #[Required]
    public string $id;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    #[Required('customer_id')]
    public string $customerID;

    /**
     * The customer gets no offer after this time.
     */
    #[Required('expires_at')]
    public \DateTimeInterface $expiresAt;

    #[Required('first_payment_id')]
    public string $firstPaymentID;

    #[Required('funnel_id')]
    public string $funnelID;

    /**
     * The state of an upsell journey.
     *
     * @var value-of<UpsellJourneyStatus> $status
     */
    #[Required(enum: UpsellJourneyStatus::class)]
    public string $status;

    /**
     * The offers of the journey, in the order that the customer reached them.
     *
     * @var list<UpsellJourneyStep> $steps
     */
    #[Required(list: UpsellJourneyStep::class)]
    public array $steps;

    /**
     * The version of the funnel that the customer saw.
     */
    #[Required('version_no')]
    public int $versionNo;

    /**
     * `new UpsellJourney()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellJourney::with(
     *   id: ...,
     *   createdAt: ...,
     *   customerID: ...,
     *   expiresAt: ...,
     *   firstPaymentID: ...,
     *   funnelID: ...,
     *   status: ...,
     *   steps: ...,
     *   versionNo: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellJourney)
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withCustomerID(...)
     *   ->withExpiresAt(...)
     *   ->withFirstPaymentID(...)
     *   ->withFunnelID(...)
     *   ->withStatus(...)
     *   ->withSteps(...)
     *   ->withVersionNo(...)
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
     * @param UpsellJourneyStatus|value-of<UpsellJourneyStatus> $status
     * @param list<UpsellJourneyStep|UpsellJourneyStepShape> $steps
     */
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        string $customerID,
        \DateTimeInterface $expiresAt,
        string $firstPaymentID,
        string $funnelID,
        UpsellJourneyStatus|string $status,
        array $steps,
        int $versionNo,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['customerID'] = $customerID;
        $self['expiresAt'] = $expiresAt;
        $self['firstPaymentID'] = $firstPaymentID;
        $self['funnelID'] = $funnelID;
        $self['status'] = $status;
        $self['steps'] = $steps;
        $self['versionNo'] = $versionNo;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    public function withCustomerID(string $customerID): self
    {
        $self = clone $this;
        $self['customerID'] = $customerID;

        return $self;
    }

    /**
     * The customer gets no offer after this time.
     */
    public function withExpiresAt(\DateTimeInterface $expiresAt): self
    {
        $self = clone $this;
        $self['expiresAt'] = $expiresAt;

        return $self;
    }

    public function withFirstPaymentID(string $firstPaymentID): self
    {
        $self = clone $this;
        $self['firstPaymentID'] = $firstPaymentID;

        return $self;
    }

    public function withFunnelID(string $funnelID): self
    {
        $self = clone $this;
        $self['funnelID'] = $funnelID;

        return $self;
    }

    /**
     * The state of an upsell journey.
     *
     * @param UpsellJourneyStatus|value-of<UpsellJourneyStatus> $status
     */
    public function withStatus(UpsellJourneyStatus|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * The offers of the journey, in the order that the customer reached them.
     *
     * @param list<UpsellJourneyStep|UpsellJourneyStepShape> $steps
     */
    public function withSteps(array $steps): self
    {
        $self = clone $this;
        $self['steps'] = $steps;

        return $self;
    }

    /**
     * The version of the funnel that the customer saw.
     */
    public function withVersionNo(int $versionNo): self
    {
        $self = clone $this;
        $self['versionNo'] = $versionNo;

        return $self;
    }
}
