<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The succeeded payments of an offer in one currency. A refund does not decrease the amount.
 *
 * @phpstan-type UpsellReportRevenueShape = array{
 *   amount: int, currency: string, payments: int
 * }
 */
final class UpsellReportRevenue implements BaseModel
{
    /** @use SdkModel<UpsellReportRevenueShape> */
    use SdkModel;

    /**
     * In the smallest unit of the currency.
     */
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Required]
    public int $payments;

    /**
     * `new UpsellReportRevenue()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellReportRevenue::with(amount: ..., currency: ..., payments: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellReportRevenue)->withAmount(...)->withCurrency(...)->withPayments(...)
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
        int $amount,
        string $currency,
        int $payments
    ): self {
        $self = new self;

        $self['amount'] = $amount;
        $self['currency'] = $currency;
        $self['payments'] = $payments;

        return $self;
    }

    /**
     * In the smallest unit of the currency.
     */
    public function withAmount(int $amount): self
    {
        $self = clone $this;
        $self['amount'] = $amount;

        return $self;
    }

    public function withCurrency(string $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }

    public function withPayments(int $payments): self
    {
        $self = clone $this;
        $self['payments'] = $payments;

        return $self;
    }
}
