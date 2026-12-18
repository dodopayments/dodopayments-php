<?php

declare(strict_types=1);

namespace Dodopayments\CheckoutSessions;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Discounts\DiscountType;

/**
 * One code that changed a line, for the quote.
 *
 * @phpstan-type AppliedDiscountShape = array{
 *   amount: int,
 *   amountSaved: int,
 *   code: string,
 *   discountID: string,
 *   type: DiscountType|value-of<DiscountType>,
 *   cycles?: int|null,
 * }
 */
final class AppliedDiscount implements BaseModel
{
    /** @use SdkModel<AppliedDiscountShape> */
    use SdkModel;

    /**
     * The amount of the code: basis points for `percentage`, subunits for `flat`.
     */
    #[Required]
    public int $amount;

    /**
     * The deduction of this code on this line, in the response currency. The quote rounds each
     * deduction alone. After a currency conversion or an adaptive fee, the sum can differ from
     * the line discount by the rounding of the unit prices.
     */
    #[Required('amount_saved')]
    public int $amountSaved;

    #[Required]
    public string $code;

    #[Required('discount_id')]
    public string $discountID;

    /**
     * `percentage` or `flat`.
     *
     * @var value-of<DiscountType> $type
     */
    #[Required(enum: DiscountType::class)]
    public string $type;

    /**
     * The number of cycles of the code. `None` applies to each renewal.
     */
    #[Optional(nullable: true)]
    public ?int $cycles;

    /**
     * `new AppliedDiscount()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AppliedDiscount::with(
     *   amount: ..., amountSaved: ..., code: ..., discountID: ..., type: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AppliedDiscount)
     *   ->withAmount(...)
     *   ->withAmountSaved(...)
     *   ->withCode(...)
     *   ->withDiscountID(...)
     *   ->withType(...)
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
     * @param DiscountType|value-of<DiscountType> $type
     */
    public static function with(
        int $amount,
        int $amountSaved,
        string $code,
        string $discountID,
        DiscountType|string $type,
        ?int $cycles = null,
    ): self {
        $self = new self;

        $self['amount'] = $amount;
        $self['amountSaved'] = $amountSaved;
        $self['code'] = $code;
        $self['discountID'] = $discountID;
        $self['type'] = $type;

        null !== $cycles && $self['cycles'] = $cycles;

        return $self;
    }

    /**
     * The amount of the code: basis points for `percentage`, subunits for `flat`.
     */
    public function withAmount(int $amount): self
    {
        $self = clone $this;
        $self['amount'] = $amount;

        return $self;
    }

    /**
     * The deduction of this code on this line, in the response currency. The quote rounds each
     * deduction alone. After a currency conversion or an adaptive fee, the sum can differ from
     * the line discount by the rounding of the unit prices.
     */
    public function withAmountSaved(int $amountSaved): self
    {
        $self = clone $this;
        $self['amountSaved'] = $amountSaved;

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
     * `percentage` or `flat`.
     *
     * @param DiscountType|value-of<DiscountType> $type
     */
    public function withType(DiscountType|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The number of cycles of the code. `None` applies to each renewal.
     */
    public function withCycles(?int $cycles): self
    {
        $self = clone $this;
        $self['cycles'] = $cycles;

        return $self;
    }
}
