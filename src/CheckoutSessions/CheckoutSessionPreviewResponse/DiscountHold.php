<?php

declare(strict_types=1);

namespace Dodopayments\CheckoutSessions\CheckoutSessionPreviewResponse;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * A discount code that holds of unpaid payments fill.
 *
 * @phpstan-type DiscountHoldShape = array{
 *   code: string,
 *   discountID: string,
 *   timesReserved: int,
 *   timesUsed: int,
 *   usageLimit: int,
 * }
 */
final class DiscountHold implements BaseModel
{
    /** @use SdkModel<DiscountHoldShape> */
    use SdkModel;

    #[Required]
    public string $code;

    #[Required('discount_id')]
    public string $discountID;

    /**
     * The uses that unpaid payments and open invoices hold now.
     */
    #[Required('times_reserved')]
    public int $timesReserved;

    #[Required('times_used')]
    public int $timesUsed;

    #[Required('usage_limit')]
    public int $usageLimit;

    /**
     * `new DiscountHold()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DiscountHold::with(
     *   code: ...,
     *   discountID: ...,
     *   timesReserved: ...,
     *   timesUsed: ...,
     *   usageLimit: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DiscountHold)
     *   ->withCode(...)
     *   ->withDiscountID(...)
     *   ->withTimesReserved(...)
     *   ->withTimesUsed(...)
     *   ->withUsageLimit(...)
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
        string $code,
        string $discountID,
        int $timesReserved,
        int $timesUsed,
        int $usageLimit,
    ): self {
        $self = new self;

        $self['code'] = $code;
        $self['discountID'] = $discountID;
        $self['timesReserved'] = $timesReserved;
        $self['timesUsed'] = $timesUsed;
        $self['usageLimit'] = $usageLimit;

        return $self;
    }

    public function withCode(string $code): self
    {
        $self = clone $this;
        $self['code'] = $code;

        return $self;
    }

    public function withDiscountID(string $discountID): self
    {
        $self = clone $this;
        $self['discountID'] = $discountID;

        return $self;
    }

    /**
     * The uses that unpaid payments and open invoices hold now.
     */
    public function withTimesReserved(int $timesReserved): self
    {
        $self = clone $this;
        $self['timesReserved'] = $timesReserved;

        return $self;
    }

    public function withTimesUsed(int $timesUsed): self
    {
        $self = clone $this;
        $self['timesUsed'] = $timesUsed;

        return $self;
    }

    public function withUsageLimit(int $usageLimit): self
    {
        $self = clone $this;
        $self['usageLimit'] = $usageLimit;

        return $self;
    }
}
