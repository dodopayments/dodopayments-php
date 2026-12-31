<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * Lists the funnels of the business, the newest first.
 *
 * @see Dodopayments\Services\UpsellFunnelsService::list()
 *
 * @phpstan-type UpsellFunnelListParamsShape = array{
 *   pageNumber?: int|null,
 *   pageSize?: int|null,
 *   status?: null|UpsellFunnelStatus|value-of<UpsellFunnelStatus>,
 * }
 */
final class UpsellFunnelListParams implements BaseModel
{
    /** @use SdkModel<UpsellFunnelListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The default is 0, the first page.
     */
    #[Optional]
    public ?int $pageNumber;

    /**
     * 1 to 100. The default is 10.
     */
    #[Optional]
    public ?int $pageSize;

    /**
     * With no status, the list has the funnels of each status.
     *
     * @var value-of<UpsellFunnelStatus>|null $status
     */
    #[Optional(enum: UpsellFunnelStatus::class)]
    public ?string $status;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param UpsellFunnelStatus|value-of<UpsellFunnelStatus>|null $status
     */
    public static function with(
        ?int $pageNumber = null,
        ?int $pageSize = null,
        UpsellFunnelStatus|string|null $status = null,
    ): self {
        $self = new self;

        null !== $pageNumber && $self['pageNumber'] = $pageNumber;
        null !== $pageSize && $self['pageSize'] = $pageSize;
        null !== $status && $self['status'] = $status;

        return $self;
    }

    /**
     * The default is 0, the first page.
     */
    public function withPageNumber(int $pageNumber): self
    {
        $self = clone $this;
        $self['pageNumber'] = $pageNumber;

        return $self;
    }

    /**
     * 1 to 100. The default is 10.
     */
    public function withPageSize(int $pageSize): self
    {
        $self = clone $this;
        $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * With no status, the list has the funnels of each status.
     *
     * @param UpsellFunnelStatus|value-of<UpsellFunnelStatus> $status
     */
    public function withStatus(UpsellFunnelStatus|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }
}
