<?php

declare(strict_types=1);

namespace Dodopayments\CreditEntitlements;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The auto top-up settings of one credit entitlement in a response.
 *
 * @phpstan-type AutoTopUpResponseShape = array{
 *   enabled: bool,
 *   credits?: string|null,
 *   maxRefillsPerPeriod?: int|null,
 *   threshold?: string|null,
 * }
 */
final class AutoTopUpResponse implements BaseModel
{
    /** @use SdkModel<AutoTopUpResponseShape> */
    use SdkModel;

    /**
     * Whether a debit below the threshold starts a refill.
     */
    #[Required]
    public bool $enabled;

    /**
     * The credits of one refill. Null uses the credits of one billing period.
     */
    #[Optional(nullable: true)]
    public ?string $credits;

    /**
     * The maximum number of refills in one billing period of the subscription.
     */
    #[Optional('max_refills_per_period', nullable: true)]
    public ?int $maxRefillsPerPeriod;

    /**
     * A refill starts when a debit takes the balance below this value.
     */
    #[Optional(nullable: true)]
    public ?string $threshold;

    /**
     * `new AutoTopUpResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AutoTopUpResponse::with(enabled: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AutoTopUpResponse)->withEnabled(...)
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
    public static function with(
        bool $enabled,
        ?string $credits = null,
        ?int $maxRefillsPerPeriod = null,
        ?string $threshold = null,
    ): self {
        $self = new self;

        $self['enabled'] = $enabled;

        null !== $credits && $self['credits'] = $credits;
        null !== $maxRefillsPerPeriod && $self['maxRefillsPerPeriod'] = $maxRefillsPerPeriod;
        null !== $threshold && $self['threshold'] = $threshold;

        return $self;
    }

    /**
     * Whether a debit below the threshold starts a refill.
     */
    public function withEnabled(bool $enabled): self
    {
        $self = clone $this;
        $self['enabled'] = $enabled;

        return $self;
    }

    /**
     * The credits of one refill. Null uses the credits of one billing period.
     */
    public function withCredits(?string $credits): self
    {
        $self = clone $this;
        $self['credits'] = $credits;

        return $self;
    }

    /**
     * The maximum number of refills in one billing period of the subscription.
     */
    public function withMaxRefillsPerPeriod(?int $maxRefillsPerPeriod): self
    {
        $self = clone $this;
        $self['maxRefillsPerPeriod'] = $maxRefillsPerPeriod;

        return $self;
    }

    /**
     * A refill starts when a debit takes the balance below this value.
     */
    public function withThreshold(?string $threshold): self
    {
        $self = clone $this;
        $self['threshold'] = $threshold;

        return $self;
    }
}
