<?php

declare(strict_types=1);

namespace Dodopayments\UpsellJourneys;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\Currency;

/**
 * @phpstan-type UpsellJourneyStepShape = array{
 *   createdAt: \DateTimeInterface,
 *   currency: Currency|value-of<Currency>,
 *   offerID: string,
 *   outcome: UpsellStepOutcome|value-of<UpsellStepOutcome>,
 *   paymentIDs: list<string>,
 *   seq: int,
 *   updatedAt: \DateTimeInterface,
 *   payMode?: null|UpsellPayMode|value-of<UpsellPayMode>,
 *   quoteTotal?: int|null,
 * }
 */
final class UpsellJourneyStep implements BaseModel
{
    /** @use SdkModel<UpsellJourneyStepShape> */
    use SdkModel;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The currency of the first payment.
     *
     * @var value-of<Currency> $currency
     */
    #[Required(enum: Currency::class)]
    public string $currency;

    #[Required('offer_id')]
    public string $offerID;

    /**
     * The state of one offer in a journey.
     *
     * @var value-of<UpsellStepOutcome> $outcome
     */
    #[Required(enum: UpsellStepOutcome::class)]
    public string $outcome;

    /**
     * Each payment of the offer, also a failed one. The oldest comes first.
     *
     * @var list<string> $paymentIDs
     */
    #[Required('payment_ids', list: 'string')]
    public array $paymentIDs;

    /**
     * The position of the offer in the journey. The first offer has `1`.
     */
    #[Required]
    public int $seq;

    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `null` for an offer that the customer did not see.
     *
     * @var value-of<UpsellPayMode>|null $payMode
     */
    #[Optional('pay_mode', enum: UpsellPayMode::class, nullable: true)]
    public ?string $payMode;

    /**
     * The price that the customer saw, with tax, in the smallest unit of `currency`.
     */
    #[Optional('quote_total', nullable: true)]
    public ?int $quoteTotal;

    /**
     * `new UpsellJourneyStep()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellJourneyStep::with(
     *   createdAt: ...,
     *   currency: ...,
     *   offerID: ...,
     *   outcome: ...,
     *   paymentIDs: ...,
     *   seq: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellJourneyStep)
     *   ->withCreatedAt(...)
     *   ->withCurrency(...)
     *   ->withOfferID(...)
     *   ->withOutcome(...)
     *   ->withPaymentIDs(...)
     *   ->withSeq(...)
     *   ->withUpdatedAt(...)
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
     * @param Currency|value-of<Currency> $currency
     * @param UpsellStepOutcome|value-of<UpsellStepOutcome> $outcome
     * @param list<string> $paymentIDs
     * @param UpsellPayMode|value-of<UpsellPayMode>|null $payMode
     */
    public static function with(
        \DateTimeInterface $createdAt,
        Currency|string $currency,
        string $offerID,
        UpsellStepOutcome|string $outcome,
        array $paymentIDs,
        int $seq,
        \DateTimeInterface $updatedAt,
        UpsellPayMode|string|null $payMode = null,
        ?int $quoteTotal = null,
    ): self {
        $self = new self;

        $self['createdAt'] = $createdAt;
        $self['currency'] = $currency;
        $self['offerID'] = $offerID;
        $self['outcome'] = $outcome;
        $self['paymentIDs'] = $paymentIDs;
        $self['seq'] = $seq;
        $self['updatedAt'] = $updatedAt;

        null !== $payMode && $self['payMode'] = $payMode;
        null !== $quoteTotal && $self['quoteTotal'] = $quoteTotal;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The currency of the first payment.
     *
     * @param Currency|value-of<Currency> $currency
     */
    public function withCurrency(Currency|string $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }

    public function withOfferID(string $offerID): self
    {
        $self = clone $this;
        $self['offerID'] = $offerID;

        return $self;
    }

    /**
     * The state of one offer in a journey.
     *
     * @param UpsellStepOutcome|value-of<UpsellStepOutcome> $outcome
     */
    public function withOutcome(UpsellStepOutcome|string $outcome): self
    {
        $self = clone $this;
        $self['outcome'] = $outcome;

        return $self;
    }

    /**
     * Each payment of the offer, also a failed one. The oldest comes first.
     *
     * @param list<string> $paymentIDs
     */
    public function withPaymentIDs(array $paymentIDs): self
    {
        $self = clone $this;
        $self['paymentIDs'] = $paymentIDs;

        return $self;
    }

    /**
     * The position of the offer in the journey. The first offer has `1`.
     */
    public function withSeq(int $seq): self
    {
        $self = clone $this;
        $self['seq'] = $seq;

        return $self;
    }

    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * `null` for an offer that the customer did not see.
     *
     * @param UpsellPayMode|value-of<UpsellPayMode>|null $payMode
     */
    public function withPayMode(UpsellPayMode|string|null $payMode): self
    {
        $self = clone $this;
        $self['payMode'] = $payMode;

        return $self;
    }

    /**
     * The price that the customer saw, with tax, in the smallest unit of `currency`.
     */
    public function withQuoteTotal(?int $quoteTotal): self
    {
        $self = clone $this;
        $self['quoteTotal'] = $quoteTotal;

        return $self;
    }
}
