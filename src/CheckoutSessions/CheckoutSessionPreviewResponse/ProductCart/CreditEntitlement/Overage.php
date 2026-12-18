<?php

declare(strict_types=1);

namespace Dodopayments\CheckoutSessions\CheckoutSessionPreviewResponse\ProductCart\CreditEntitlement;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\Currency;

/**
 * Price of each credit used beyond the balance. Null when overage is not billed.
 *
 * @phpstan-type OverageShape = array{
 *   currency: Currency|value-of<Currency>, pricePerUnit: string
 * }
 */
final class Overage implements BaseModel
{
    /** @use SdkModel<OverageShape> */
    use SdkModel;

    /** @var value-of<Currency> $currency */
    #[Required(enum: Currency::class)]
    public string $currency;

    /**
     * Price of one credit, in the lowest denomination of `currency`.
     */
    #[Required('price_per_unit')]
    public string $pricePerUnit;

    /**
     * `new Overage()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Overage::with(currency: ..., pricePerUnit: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Overage)->withCurrency(...)->withPricePerUnit(...)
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
    public static function with(
        Currency|string $currency,
        string $pricePerUnit
    ): self {
        $self = new self;

        $self['currency'] = $currency;
        $self['pricePerUnit'] = $pricePerUnit;

        return $self;
    }

    /**
     * @param Currency|value-of<Currency> $currency
     */
    public function withCurrency(Currency|string $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }

    /**
     * Price of one credit, in the lowest denomination of `currency`.
     */
    public function withPricePerUnit(string $pricePerUnit): self
    {
        $self = clone $this;
        $self['pricePerUnit'] = $pricePerUnit;

        return $self;
    }
}
