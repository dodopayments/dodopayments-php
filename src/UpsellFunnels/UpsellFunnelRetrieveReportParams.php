<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * Gives the result of each offer of one version, and the paths of the customers. The counts can be
 * some minutes late.
 *
 * @see Dodopayments\Services\UpsellFunnelsService::retrieveReport()
 *
 * @phpstan-type UpsellFunnelRetrieveReportParamsShape = array{
 *   from?: \DateTimeInterface|null,
 *   to?: \DateTimeInterface|null,
 *   version?: int|null,
 * }
 */
final class UpsellFunnelRetrieveReportParams implements BaseModel
{
    /** @use SdkModel<UpsellFunnelRetrieveReportParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The report counts the journeys that started at or after this time. The default is 30 days
     * before `to`.
     */
    #[Optional]
    public ?\DateTimeInterface $from;

    /**
     * The end of the date range. The default is now, and a later time counts as now. The range can
     * have a maximum of 366 days.
     */
    #[Optional]
    public ?\DateTimeInterface $to;

    /**
     * The number of a published version. The default is the live version.
     */
    #[Optional]
    public ?int $version;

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
        ?\DateTimeInterface $from = null,
        ?\DateTimeInterface $to = null,
        ?int $version = null,
    ): self {
        $self = new self;

        null !== $from && $self['from'] = $from;
        null !== $to && $self['to'] = $to;
        null !== $version && $self['version'] = $version;

        return $self;
    }

    /**
     * The report counts the journeys that started at or after this time. The default is 30 days
     * before `to`.
     */
    public function withFrom(\DateTimeInterface $from): self
    {
        $self = clone $this;
        $self['from'] = $from;

        return $self;
    }

    /**
     * The end of the date range. The default is now, and a later time counts as now. The range can
     * have a maximum of 366 days.
     */
    public function withTo(\DateTimeInterface $to): self
    {
        $self = clone $this;
        $self['to'] = $to;

        return $self;
    }

    /**
     * The number of a published version. The default is the live version.
     */
    public function withVersion(int $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }
}
