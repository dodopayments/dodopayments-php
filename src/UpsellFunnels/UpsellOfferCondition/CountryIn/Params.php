<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels\UpsellOfferCondition\CountryIn;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\CountryCode;

/**
 * The billing country of the first payment is one of `countries`.
 *
 * @phpstan-type ParamsShape = array{
 *   countries: list<CountryCode|value-of<CountryCode>>
 * }
 */
final class Params implements BaseModel
{
    /** @use SdkModel<ParamsShape> */
    use SdkModel;

    /** @var list<value-of<CountryCode>> $countries */
    #[Required(list: CountryCode::class)]
    public array $countries;

    /**
     * `new Params()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Params::with(countries: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Params)->withCountries(...)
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
     * @param list<CountryCode|value-of<CountryCode>> $countries
     */
    public static function with(array $countries): self
    {
        $self = new self;

        $self['countries'] = $countries;

        return $self;
    }

    /**
     * @param list<CountryCode|value-of<CountryCode>> $countries
     */
    public function withCountries(array $countries): self
    {
        $self = clone $this;
        $self['countries'] = $countries;

        return $self;
    }
}
