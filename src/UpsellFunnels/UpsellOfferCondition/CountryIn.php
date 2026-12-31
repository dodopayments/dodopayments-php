<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels\UpsellOfferCondition;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\UpsellFunnels\UpsellOfferCondition\CountryIn\Params;

/**
 * The billing country of the first payment is one of `countries`.
 *
 * @phpstan-import-type ParamsShape from \Dodopayments\UpsellFunnels\UpsellOfferCondition\CountryIn\Params
 *
 * @phpstan-type CountryInShape = array{
 *   kind: 'country_in', params: Params|ParamsShape
 * }
 */
final class CountryIn implements BaseModel
{
    /** @use SdkModel<CountryInShape> */
    use SdkModel;

    /** @var 'country_in' $kind */
    #[Required]
    public string $kind = 'country_in';

    /**
     * The billing country of the first payment is one of `countries`.
     */
    #[Required]
    public Params $params;

    /**
     * `new CountryIn()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CountryIn::with(params: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CountryIn)->withParams(...)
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
     * @param Params|ParamsShape $params
     */
    public static function with(Params|array $params): self
    {
        $self = new self;

        $self['params'] = $params;

        return $self;
    }

    /**
     * @param 'country_in' $kind
     */
    public function withKind(string $kind): self
    {
        $self = clone $this;
        $self['kind'] = $kind;

        return $self;
    }

    /**
     * The billing country of the first payment is one of `countries`.
     *
     * @param Params|ParamsShape $params
     */
    public function withParams(Params|array $params): self
    {
        $self = clone $this;
        $self['params'] = $params;

        return $self;
    }
}
