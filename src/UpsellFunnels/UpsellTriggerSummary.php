<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-type UpsellTriggerSummaryShape = array{
 *   refID: string,
 *   scope: UpsellTriggerScope|value-of<UpsellTriggerScope>,
 *   name?: string|null,
 * }
 */
final class UpsellTriggerSummary implements BaseModel
{
    /** @use SdkModel<UpsellTriggerSummaryShape> */
    use SdkModel;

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
     * The name of the product or of the collection.
     */
    #[Optional(nullable: true)]
    public ?string $name;

    /**
     * `new UpsellTriggerSummary()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellTriggerSummary::with(refID: ..., scope: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellTriggerSummary)->withRefID(...)->withScope(...)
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
        UpsellTriggerScope|string $scope,
        ?string $name = null
    ): self {
        $self = new self;

        $self['refID'] = $refID;
        $self['scope'] = $scope;

        null !== $name && $self['name'] = $name;

        return $self;
    }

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

    /**
     * The name of the product or of the collection.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
