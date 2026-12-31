<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The result of one version of a funnel.
 *
 * @phpstan-import-type UpsellReportEdgeShape from \Dodopayments\UpsellFunnels\UpsellReportEdge
 * @phpstan-import-type UpsellReportOfferShape from \Dodopayments\UpsellFunnels\UpsellReportOffer
 *
 * @phpstan-type UpsellReportShape = array{
 *   edges: list<UpsellReportEdge|UpsellReportEdgeShape>,
 *   journeys: int,
 *   offers: list<UpsellReportOffer|UpsellReportOfferShape>,
 *   versionNo: int,
 * }
 */
final class UpsellReport implements BaseModel
{
    /** @use SdkModel<UpsellReportShape> */
    use SdkModel;

    /**
     * The paths of the customers. An edge with no customer is not in the list.
     *
     * @var list<UpsellReportEdge> $edges
     */
    #[Required(list: UpsellReportEdge::class)]
    public array $edges;

    /**
     * How many journeys started in the date range.
     */
    #[Required]
    public int $journeys;

    /**
     * Each offer of the version, the first offer first.
     *
     * @var list<UpsellReportOffer> $offers
     */
    #[Required(list: UpsellReportOffer::class)]
    public array $offers;

    #[Required('version_no')]
    public int $versionNo;

    /**
     * `new UpsellReport()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellReport::with(edges: ..., journeys: ..., offers: ..., versionNo: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellReport)
     *   ->withEdges(...)
     *   ->withJourneys(...)
     *   ->withOffers(...)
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
     * @param list<UpsellReportEdge|UpsellReportEdgeShape> $edges
     * @param list<UpsellReportOffer|UpsellReportOfferShape> $offers
     */
    public static function with(
        array $edges,
        int $journeys,
        array $offers,
        int $versionNo
    ): self {
        $self = new self;

        $self['edges'] = $edges;
        $self['journeys'] = $journeys;
        $self['offers'] = $offers;
        $self['versionNo'] = $versionNo;

        return $self;
    }

    /**
     * The paths of the customers. An edge with no customer is not in the list.
     *
     * @param list<UpsellReportEdge|UpsellReportEdgeShape> $edges
     */
    public function withEdges(array $edges): self
    {
        $self = clone $this;
        $self['edges'] = $edges;

        return $self;
    }

    /**
     * How many journeys started in the date range.
     */
    public function withJourneys(int $journeys): self
    {
        $self = clone $this;
        $self['journeys'] = $journeys;

        return $self;
    }

    /**
     * Each offer of the version, the first offer first.
     *
     * @param list<UpsellReportOffer|UpsellReportOfferShape> $offers
     */
    public function withOffers(array $offers): self
    {
        $self = clone $this;
        $self['offers'] = $offers;

        return $self;
    }

    public function withVersionNo(int $versionNo): self
    {
        $self = clone $this;
        $self['versionNo'] = $versionNo;

        return $self;
    }
}
