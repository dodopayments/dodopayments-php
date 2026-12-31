<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels\UpsellOfferCondition;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The customer can pay for the offer with one click.
 *
 * @phpstan-type OneClickAvailableShape = array{
 *   kind: 'one_click_available', params: mixed
 * }
 */
final class OneClickAvailable implements BaseModel
{
    /** @use SdkModel<OneClickAvailableShape> */
    use SdkModel;

    /** @var 'one_click_available' $kind */
    #[Required]
    public string $kind = 'one_click_available';

    /**
     * The customer can pay for the offer with one click.
     */
    #[Required]
    public mixed $params;

    /**
     * `new OneClickAvailable()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * OneClickAvailable::with(params: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new OneClickAvailable)->withParams(...)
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
    public static function with(mixed $params): self
    {
        $self = new self;

        $self['params'] = $params;

        return $self;
    }

    /**
     * @param 'one_click_available' $kind
     */
    public function withKind(string $kind): self
    {
        $self = clone $this;
        $self['kind'] = $kind;

        return $self;
    }

    /**
     * The customer can pay for the offer with one click.
     */
    public function withParams(mixed $params): self
    {
        $self = clone $this;
        $self['params'] = $params;

        return $self;
    }
}
