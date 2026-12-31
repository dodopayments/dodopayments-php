<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * Adds a funnel with the status `draft` and an empty draft.
 *
 * @see Dodopayments\Services\UpsellFunnelsService::create()
 *
 * @phpstan-type UpsellFunnelCreateParamsShape = array{name: string}
 */
final class UpsellFunnelCreateParams implements BaseModel
{
    /** @use SdkModel<UpsellFunnelCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The name that the merchant sees. Customers do not see it.
     */
    #[Required]
    public string $name;

    /**
     * `new UpsellFunnelCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellFunnelCreateParams::with(name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellFunnelCreateParams)->withName(...)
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
