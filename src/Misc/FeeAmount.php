<?php

declare(strict_types=1);

namespace Dodopayments\Misc;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * A fee that Dodo takes, net of its reversals.
 *
 * @phpstan-type FeeAmountShape = array{
 *   amount: int, currency: Currency|value-of<Currency>
 * }
 */
final class FeeAmount implements BaseModel
{
    /** @use SdkModel<FeeAmountShape> */
    use SdkModel;

    /**
     * The fee in the smallest unit of `currency`, for example cents for USD.
     */
    #[Required]
    public int $amount;

    /**
     * The currency of the fee.
     *
     * @var value-of<Currency> $currency
     */
    #[Required(enum: Currency::class)]
    public string $currency;

    /**
     * `new FeeAmount()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * FeeAmount::with(amount: ..., currency: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new FeeAmount)->withAmount(...)->withCurrency(...)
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
     * @param Currency|value-of<Currency> $currency
     */
    public static function with(int $amount, Currency|string $currency): self
    {
        $self = new self;

        $self['amount'] = $amount;
        $self['currency'] = $currency;

        return $self;
    }

    /**
     * The fee in the smallest unit of `currency`, for example cents for USD.
     */
    public function withAmount(int $amount): self
    {
        $self = clone $this;
        $self['amount'] = $amount;

        return $self;
    }

    /**
     * The currency of the fee.
     *
     * @param Currency|value-of<Currency> $currency
     */
    public function withCurrency(Currency|string $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }
}
