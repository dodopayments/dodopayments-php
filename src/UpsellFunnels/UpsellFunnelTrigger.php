<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * A product or a collection that starts the funnel.
 *
 * @phpstan-type UpsellFunnelTriggerShape = array{
 *   refID: string, scope: UpsellTriggerScope|value-of<UpsellTriggerScope>
 * }
 */
final class UpsellFunnelTrigger implements BaseModel
{
    /** @use SdkModel<UpsellFunnelTriggerShape> */
    use SdkModel;

    /**
     * The ID of the product or of the collection.
     */
    #[Required('ref_id')]
    public string $refID;

    /**
     * The kind of item that `ref_id` of a trigger names.
     *
     * @var value-of<UpsellTriggerScope> $scope
     */
    #[Required(enum: UpsellTriggerScope::class)]
    public string $scope;

    /**
     * `new UpsellFunnelTrigger()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellFunnelTrigger::with(refID: ..., scope: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellFunnelTrigger)->withRefID(...)->withScope(...)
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
     * @param UpsellTriggerScope|value-of<UpsellTriggerScope> $scope
     */
    public static function with(
        string $refID,
        UpsellTriggerScope|string $scope
    ): self {
        $self = new self;

        $self['refID'] = $refID;
        $self['scope'] = $scope;

        return $self;
    }

    /**
     * The ID of the product or of the collection.
     */
    public function withRefID(string $refID): self
    {
        $self = clone $this;
        $self['refID'] = $refID;

        return $self;
    }

    /**
     * The kind of item that `ref_id` of a trigger names.
     *
     * @param UpsellTriggerScope|value-of<UpsellTriggerScope> $scope
     */
    public function withScope(UpsellTriggerScope|string $scope): self
    {
        $self = clone $this;
        $self['scope'] = $scope;

        return $self;
    }
}
