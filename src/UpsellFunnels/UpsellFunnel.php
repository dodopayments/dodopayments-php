<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * An upsell funnel with its live version and its draft.
 *
 * @phpstan-import-type UpsellFunnelVersionShape from \Dodopayments\UpsellFunnels\UpsellFunnelVersion
 *
 * @phpstan-type UpsellFunnelShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   name: string,
 *   status: UpsellFunnelStatus|value-of<UpsellFunnelStatus>,
 *   updatedAt: \DateTimeInterface,
 *   draft?: null|UpsellFunnelVersion|UpsellFunnelVersionShape,
 *   liveVersion?: null|UpsellFunnelVersion|UpsellFunnelVersionShape,
 * }
 */
final class UpsellFunnel implements BaseModel
{
    /** @use SdkModel<UpsellFunnelShape> */
    use SdkModel;

    #[Required]
    public string $id;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    #[Required]
    public string $name;

    /**
     * The status of an upsell funnel. Only a live funnel shows offers.
     *
     * @var value-of<UpsellFunnelStatus> $status
     */
    #[Required(enum: UpsellFunnelStatus::class)]
    public string $status;

    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * The changes that are not published. `null` when a live funnel has no changes.
     */
    #[Optional(nullable: true)]
    public ?UpsellFunnelVersion $draft;

    /**
     * The version that customers see. `null` when the funnel is not live.
     */
    #[Optional('live_version', nullable: true)]
    public ?UpsellFunnelVersion $liveVersion;

    /**
     * `new UpsellFunnel()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellFunnel::with(
     *   id: ..., createdAt: ..., name: ..., status: ..., updatedAt: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellFunnel)
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withName(...)
     *   ->withStatus(...)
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
     * @param UpsellFunnelVersion|UpsellFunnelVersionShape|null $draft
     * @param UpsellFunnelVersion|UpsellFunnelVersionShape|null $liveVersion
     */
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        string $name,
        UpsellFunnelStatus|string $status,
        \DateTimeInterface $updatedAt,
        UpsellFunnelVersion|array|null $draft = null,
        UpsellFunnelVersion|array|null $liveVersion = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['name'] = $name;
        $self['status'] = $status;
        $self['updatedAt'] = $updatedAt;

        null !== $draft && $self['draft'] = $draft;
        null !== $liveVersion && $self['liveVersion'] = $liveVersion;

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

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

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

    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The changes that are not published. `null` when a live funnel has no changes.
     *
     * @param UpsellFunnelVersion|UpsellFunnelVersionShape|null $draft
     */
    public function withDraft(UpsellFunnelVersion|array|null $draft): self
    {
        $self = clone $this;
        $self['draft'] = $draft;

        return $self;
    }

    /**
     * The version that customers see. `null` when the funnel is not live.
     *
     * @param UpsellFunnelVersion|UpsellFunnelVersionShape|null $liveVersion
     */
    public function withLiveVersion(
        UpsellFunnelVersion|array|null $liveVersion
    ): self {
        $self = clone $this;
        $self['liveVersion'] = $liveVersion;

        return $self;
    }
}
