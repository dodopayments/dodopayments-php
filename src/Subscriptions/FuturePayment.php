<?php

declare(strict_types=1);

namespace Dodopayments\Subscriptions;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * One block of renewals at the same amount. A new block starts each time a code ends.
 *
 * @phpstan-type FuturePaymentShape = array{
 *   amount: int, startsAt: string, tax: int, cycles?: int|null
 * }
 */
final class FuturePayment implements BaseModel
{
    /** @use SdkModel<FuturePaymentShape> */
    use SdkModel;

    /**
     * The amount of each renewal, including tax, in the response currency. A block after a code
     * ends is an estimate: that renewal can round the price again, for example to a charm price.
     */
    #[Required]
    public int $amount;

    /**
     * The date of the first renewal of the block.
     */
    #[Required('starts_at')]
    public string $startsAt;

    /**
     * The tax in `amount`. It is an estimate when `amount` is an estimate.
     */
    #[Required]
    public int $tax;

    /**
     * The number of renewals at this amount. `None` has no end.
     */
    #[Optional(nullable: true)]
    public ?int $cycles;

    /**
     * `new FuturePayment()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * FuturePayment::with(amount: ..., startsAt: ..., tax: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new FuturePayment)->withAmount(...)->withStartsAt(...)->withTax(...)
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
        string $startsAt,
        int $tax,
        ?int $cycles = null
    ): self {
        $self = new self;

        $self['amount'] = $amount;
        $self['startsAt'] = $startsAt;
        $self['tax'] = $tax;

        null !== $cycles && $self['cycles'] = $cycles;

        return $self;
    }

    /**
     * The amount of each renewal, including tax, in the response currency. A block after a code
     * ends is an estimate: that renewal can round the price again, for example to a charm price.
     */
    public function withAmount(int $amount): self
    {
        $self = clone $this;
        $self['amount'] = $amount;

        return $self;
    }

    /**
     * The date of the first renewal of the block.
     */
    public function withStartsAt(string $startsAt): self
    {
        $self = clone $this;
        $self['startsAt'] = $startsAt;

        return $self;
    }

    /**
     * The tax in `amount`. It is an estimate when `amount` is an estimate.
     */
    public function withTax(int $tax): self
    {
        $self = clone $this;
        $self['tax'] = $tax;

        return $self;
    }

    /**
     * The number of renewals at this amount. `None` has no end.
     */
    public function withCycles(?int $cycles): self
    {
        $self = clone $this;
        $self['cycles'] = $cycles;

        return $self;
    }
}
