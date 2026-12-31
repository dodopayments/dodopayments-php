<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * `triggers` and `offer_count` come from the live version, or from the draft of a funnel that is
 * not live.
 *
 * @phpstan-import-type UpsellTriggerSummaryShape from \Dodopayments\UpsellFunnels\UpsellTriggerSummary
 *
 * @phpstan-type UpsellFunnelListItemShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   hasDraft: bool,
 *   name: string,
 *   offerCount: int,
 *   status: UpsellFunnelStatus|value-of<UpsellFunnelStatus>,
 *   triggers: list<UpsellTriggerSummary|UpsellTriggerSummaryShape>,
 *   updatedAt: \DateTimeInterface,
 *   liveVersionID?: string|null,
 * }
 */
final class UpsellFunnelListItem implements BaseModel
{
    /** @use SdkModel<UpsellFunnelListItemShape> */
    use SdkModel;

    #[Required]
    public string $id;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * For a live funnel, `true` means that it has changes to publish. Always `true` for a funnel
     * that is not live.
     */
    #[Required('has_draft')]
    public bool $hasDraft;

    #[Required]
    public string $name;

    #[Required('offer_count')]
    public int $offerCount;

    /**
     * The status of an upsell funnel. Only a live funnel shows offers.
     *
     * @var value-of<UpsellFunnelStatus> $status
     */
    #[Required(enum: UpsellFunnelStatus::class)]
    public string $status;

    /** @var list<UpsellTriggerSummary> $triggers */
    #[Required(list: UpsellTriggerSummary::class)]
    public array $triggers;

    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    #[Optional('live_version_id', nullable: true)]
    public ?string $liveVersionID;

    /**
     * `new UpsellFunnelListItem()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellFunnelListItem::with(
     *   id: ...,
     *   createdAt: ...,
     *   hasDraft: ...,
     *   name: ...,
     *   offerCount: ...,
     *   status: ...,
     *   triggers: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellFunnelListItem)
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withHasDraft(...)
     *   ->withName(...)
     *   ->withOfferCount(...)
     *   ->withStatus(...)
     *   ->withTriggers(...)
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
     * @param UpsellFunnelStatus|value-of<UpsellFunnelStatus> $status
     * @param list<UpsellTriggerSummary|UpsellTriggerSummaryShape> $triggers
     */
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        bool $hasDraft,
        string $name,
        int $offerCount,
        UpsellFunnelStatus|string $status,
        array $triggers,
        \DateTimeInterface $updatedAt,
        ?string $liveVersionID = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['hasDraft'] = $hasDraft;
        $self['name'] = $name;
        $self['offerCount'] = $offerCount;
        $self['status'] = $status;
        $self['triggers'] = $triggers;
        $self['updatedAt'] = $updatedAt;

        null !== $liveVersionID && $self['liveVersionID'] = $liveVersionID;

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

    /**
     * For a live funnel, `true` means that it has changes to publish. Always `true` for a funnel
     * that is not live.
     */
    public function withHasDraft(bool $hasDraft): self
    {
        $self = clone $this;
        $self['hasDraft'] = $hasDraft;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    public function withOfferCount(int $offerCount): self
    {
        $self = clone $this;
        $self['offerCount'] = $offerCount;

        return $self;
    }

    /**
     * The status of an upsell funnel. Only a live funnel shows offers.
     *
     * @param UpsellFunnelStatus|value-of<UpsellFunnelStatus> $status
     */
    public function withStatus(UpsellFunnelStatus|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * @param list<UpsellTriggerSummary|UpsellTriggerSummaryShape> $triggers
     */
    public function withTriggers(array $triggers): self
    {
        $self = clone $this;
        $self['triggers'] = $triggers;

        return $self;
    }

    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    public function withLiveVersionID(?string $liveVersionID): self
    {
        $self = clone $this;
        $self['liveVersionID'] = $liveVersionID;

        return $self;
    }
}
