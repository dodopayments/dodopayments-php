<?php

declare(strict_types=1);

namespace Dodopayments\CheckoutSessions;

use Dodopayments\CheckoutSessions\DiscountCoverage\Covers;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The lines that one code of the cart covers.
 *
 * @phpstan-type DiscountCoverageShape = array{
 *   code: string, covers: Covers|value-of<Covers>
 * }
 */
final class DiscountCoverage implements BaseModel
{
    /** @use SdkModel<DiscountCoverageShape> */
    use SdkModel;

    #[Required]
    public string $code;

    /**
     * Whether a code covers all the lines of its scope.
     *
     * @var value-of<Covers> $covers
     */
    #[Required(enum: Covers::class)]
    public string $covers;

    /**
     * `new DiscountCoverage()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DiscountCoverage::with(code: ..., covers: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DiscountCoverage)->withCode(...)->withCovers(...)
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
     * @param Covers|value-of<Covers> $covers
     */
    public static function with(string $code, Covers|string $covers): self
    {
        $self = new self;

        $self['code'] = $code;
        $self['covers'] = $covers;

        return $self;
    }

    public function withCode(string $code): self
    {
        $self = clone $this;
        $self['code'] = $code;

        return $self;
    }

    /**
     * Whether a code covers all the lines of its scope.
     *
     * @param Covers|value-of<Covers> $covers
     */
    public function withCovers(Covers|string $covers): self
    {
        $self = clone $this;
        $self['covers'] = $covers;

        return $self;
    }
}
