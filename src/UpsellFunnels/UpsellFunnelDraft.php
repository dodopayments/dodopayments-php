<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The full draft of a funnel. It replaces the stored draft.
 *
 * @phpstan-import-type UpsellDraftOfferShape from \Dodopayments\UpsellFunnels\UpsellDraftOffer
 * @phpstan-import-type UpsellFunnelTriggerShape from \Dodopayments\UpsellFunnels\UpsellFunnelTrigger
 *
 * @phpstan-type UpsellFunnelDraftShape = array{
 *   offers: list<UpsellDraftOffer|UpsellDraftOfferShape>,
 *   triggers: list<UpsellFunnelTrigger|UpsellFunnelTriggerShape>,
 *   firstOffer?: string|null,
 * }
 */
final class UpsellFunnelDraft implements BaseModel
{
    /** @use SdkModel<UpsellFunnelDraftShape> */
    use SdkModel;

    /** @var list<UpsellDraftOffer> $offers */
    #[Required(list: UpsellDraftOffer::class)]
    public array $offers;

    /**
     * One or more products, or exactly one collection.
     *
     * @var list<UpsellFunnelTrigger> $triggers
     */
    #[Required(list: UpsellFunnelTrigger::class)]
    public array $triggers;

    /**
     * The key of the first offer. Necessary when the draft has offers.
     */
    #[Optional('first_offer', nullable: true)]
    public ?string $firstOffer;

    /**
     * `new UpsellFunnelDraft()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellFunnelDraft::with(offers: ..., triggers: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellFunnelDraft)->withOffers(...)->withTriggers(...)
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
     * @param list<UpsellDraftOffer|UpsellDraftOfferShape> $offers
     * @param list<UpsellFunnelTrigger|UpsellFunnelTriggerShape> $triggers
     */
    public static function with(
        array $offers,
        array $triggers,
        ?string $firstOffer = null
    ): self {
        $self = new self;

        $self['offers'] = $offers;
        $self['triggers'] = $triggers;

        null !== $firstOffer && $self['firstOffer'] = $firstOffer;

        return $self;
    }

    /**
     * @param list<UpsellDraftOffer|UpsellDraftOfferShape> $offers
     */
    public function withOffers(array $offers): self
    {
        $self = clone $this;
        $self['offers'] = $offers;

        return $self;
    }

    /**
     * One or more products, or exactly one collection.
     *
     * @param list<UpsellFunnelTrigger|UpsellFunnelTriggerShape> $triggers
     */
    public function withTriggers(array $triggers): self
    {
        $self = clone $this;
        $self['triggers'] = $triggers;

        return $self;
    }

    /**
     * The key of the first offer. Necessary when the draft has offers.
     */
    public function withFirstOffer(?string $firstOffer): self
    {
        $self = clone $this;
        $self['firstOffer'] = $firstOffer;

        return $self;
    }
}
