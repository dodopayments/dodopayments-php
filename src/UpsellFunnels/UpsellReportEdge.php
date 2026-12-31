<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-type UpsellReportEdgeShape = array{
 *   count: int, from: string, to: string, outcome?: string|null
 * }
 */
final class UpsellReportEdge implements BaseModel
{
    /** @use SdkModel<UpsellReportEdgeShape> */
    use SdkModel;

    #[Required]
    public int $count;

    /**
     * `start` or an offer ID.
     */
    #[Required]
    public string $from;

    /**
     * An offer ID, `ended`, or `open` for an offer with no result at this time.
     */
    #[Required]
    public string $to;

    /**
     * The result of the offer `from`: `accepted`, `declined`, `timed_out`, `skipped`, `failed` or
     * `open`. `null` when `from` is `start`.
     */
    #[Optional(nullable: true)]
    public ?string $outcome;

    /**
     * `new UpsellReportEdge()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellReportEdge::with(count: ..., from: ..., to: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellReportEdge)->withCount(...)->withFrom(...)->withTo(...)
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
     */
    public static function with(
        int $count,
        string $from,
        string $to,
        ?string $outcome = null
    ): self {
        $self = new self;

        $self['count'] = $count;
        $self['from'] = $from;
        $self['to'] = $to;

        null !== $outcome && $self['outcome'] = $outcome;

        return $self;
    }

    public function withCount(int $count): self
    {
        $self = clone $this;
        $self['count'] = $count;

        return $self;
    }

    /**
     * `start` or an offer ID.
     */
    public function withFrom(string $from): self
    {
        $self = clone $this;
        $self['from'] = $from;

        return $self;
    }

    /**
     * An offer ID, `ended`, or `open` for an offer with no result at this time.
     */
    public function withTo(string $to): self
    {
        $self = clone $this;
        $self['to'] = $to;

        return $self;
    }

    /**
     * The result of the offer `from`: `accepted`, `declined`, `timed_out`, `skipped`, `failed` or
     * `open`. `null` when `from` is `start`.
     */
    public function withOutcome(?string $outcome): self
    {
        $self = clone $this;
        $self['outcome'] = $outcome;

        return $self;
    }
}
