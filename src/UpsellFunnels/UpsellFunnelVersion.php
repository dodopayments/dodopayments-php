<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type UpsellOfferShape from \Dodopayments\UpsellFunnels\UpsellOffer
 * @phpstan-import-type UpsellFunnelTriggerShape from \Dodopayments\UpsellFunnels\UpsellFunnelTrigger
 *
 * @phpstan-type UpsellFunnelVersionShape = array{
 *   id: string,
 *   offers: list<UpsellOffer|UpsellOfferShape>,
 *   triggers: list<UpsellFunnelTrigger|UpsellFunnelTriggerShape>,
 *   versionNo: int,
 *   firstOffer?: string|null,
 *   publishedAt?: \DateTimeInterface|null,
 * }
 */
final class UpsellFunnelVersion implements BaseModel
{
    /** @use SdkModel<UpsellFunnelVersionShape> */
    use SdkModel;

    #[Required]
    public string $id;

    /** @var list<UpsellOffer> $offers */
    #[Required(list: UpsellOffer::class)]
    public array $offers;

    /** @var list<UpsellFunnelTrigger> $triggers */
    #[Required(list: UpsellFunnelTrigger::class)]
    public array $triggers;

    #[Required('version_no')]
    public int $versionNo;

    /**
     * The ID of the first offer.
     */
    #[Optional('first_offer', nullable: true)]
    public ?string $firstOffer;

    /**
     * `null` for a draft.
     */
    #[Optional('published_at', nullable: true)]
    public ?\DateTimeInterface $publishedAt;

    /**
     * `new UpsellFunnelVersion()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellFunnelVersion::with(id: ..., offers: ..., triggers: ..., versionNo: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellFunnelVersion)
     *   ->withID(...)
     *   ->withOffers(...)
     *   ->withTriggers(...)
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
     * @param list<UpsellOffer|UpsellOfferShape> $offers
     * @param list<UpsellFunnelTrigger|UpsellFunnelTriggerShape> $triggers
     */
    public static function with(
        string $id,
        array $offers,
        array $triggers,
        int $versionNo,
        ?string $firstOffer = null,
        ?\DateTimeInterface $publishedAt = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['offers'] = $offers;
        $self['triggers'] = $triggers;
        $self['versionNo'] = $versionNo;

        null !== $firstOffer && $self['firstOffer'] = $firstOffer;
        null !== $publishedAt && $self['publishedAt'] = $publishedAt;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * @param list<UpsellOffer|UpsellOfferShape> $offers
     */
    public function withOffers(array $offers): self
    {
        $self = clone $this;
        $self['offers'] = $offers;

        return $self;
    }

    /**
     * @param list<UpsellFunnelTrigger|UpsellFunnelTriggerShape> $triggers
     */
    public function withTriggers(array $triggers): self
    {
        $self = clone $this;
        $self['triggers'] = $triggers;

        return $self;
    }

    public function withVersionNo(int $versionNo): self
    {
        $self = clone $this;
        $self['versionNo'] = $versionNo;

        return $self;
    }

    /**
     * The ID of the first offer.
     */
    public function withFirstOffer(?string $firstOffer): self
    {
        $self = clone $this;
        $self['firstOffer'] = $firstOffer;

        return $self;
    }

    /**
     * `null` for a draft.
     */
    public function withPublishedAt(?\DateTimeInterface $publishedAt): self
    {
        $self = clone $this;
        $self['publishedAt'] = $publishedAt;

        return $self;
    }
}
