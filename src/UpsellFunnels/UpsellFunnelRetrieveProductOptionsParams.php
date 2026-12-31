<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * Gives the products and the collections that live funnels hold, and the products that can be an
 * upgrade of `upgrade_from`. A publish can still refuse a product.
 *
 * @see Dodopayments\Services\UpsellFunnelsService::retrieveProductOptions()
 *
 * @phpstan-type UpsellFunnelRetrieveProductOptionsParamsShape = array{
 *   upgradeFrom?: string|null
 * }
 */
final class UpsellFunnelRetrieveProductOptionsParams implements BaseModel
{
    /** @use SdkModel<UpsellFunnelRetrieveProductOptionsParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The trigger product of an upgrade offer. The response then has `upgrade_products`.
     */
    #[Optional]
    public ?string $upgradeFrom;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?string $upgradeFrom = null): self
    {
        $self = new self;

        null !== $upgradeFrom && $self['upgradeFrom'] = $upgradeFrom;

        return $self;
    }

    /**
     * The trigger product of an upgrade offer. The response then has `upgrade_products`.
     */
    public function withUpgradeFrom(string $upgradeFrom): self
    {
        $self = clone $this;
        $self['upgradeFrom'] = $upgradeFrom;

        return $self;
    }
}
