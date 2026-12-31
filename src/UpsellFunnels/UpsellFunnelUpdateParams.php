<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * Changes the name of the funnel. The versions do not change.
 *
 * @see Dodopayments\Services\UpsellFunnelsService::update()
 *
 * @phpstan-type UpsellFunnelUpdateParamsShape = array{name: string}
 */
final class UpsellFunnelUpdateParams implements BaseModel
{
    /** @use SdkModel<UpsellFunnelUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The name that the merchant sees. Customers do not see it.
     */
    #[Required]
    public string $name;

    /**
     * `new UpsellFunnelUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellFunnelUpdateParams::with(name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellFunnelUpdateParams)->withName(...)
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
    public static function with(string $name): self
    {
        $self = new self;

        $self['name'] = $name;

        return $self;
    }

    /**
     * The name that the merchant sees. Customers do not see it.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
