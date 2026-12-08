<?php

declare(strict_types=1);

namespace Dodopayments\Payments;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The policy links of one brand that the customer accepted at checkout.
 *
 * @phpstan-type AcceptedPolicyShape = array{
 *   brandID: string,
 *   termsOfService: string,
 *   privacyPolicy?: string|null,
 *   refundPolicy?: string|null,
 * }
 */
final class AcceptedPolicy implements BaseModel
{
    /** @use SdkModel<AcceptedPolicyShape> */
    use SdkModel;

    /**
     * The brand of the links. The business id is the primary brand.
     */
    #[Required('brand_id')]
    public string $brandID;

    #[Required('terms_of_service')]
    public string $termsOfService;

    #[Optional('privacy_policy', nullable: true)]
    public ?string $privacyPolicy;

    #[Optional('refund_policy', nullable: true)]
    public ?string $refundPolicy;

    /**
     * `new AcceptedPolicy()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AcceptedPolicy::with(brandID: ..., termsOfService: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AcceptedPolicy)->withBrandID(...)->withTermsOfService(...)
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
        string $brandID,
        string $termsOfService,
        ?string $privacyPolicy = null,
        ?string $refundPolicy = null,
    ): self {
        $self = new self;

        $self['brandID'] = $brandID;
        $self['termsOfService'] = $termsOfService;

        null !== $privacyPolicy && $self['privacyPolicy'] = $privacyPolicy;
        null !== $refundPolicy && $self['refundPolicy'] = $refundPolicy;

        return $self;
    }

    /**
     * The brand of the links. The business id is the primary brand.
     */
    public function withBrandID(string $brandID): self
    {
        $self = clone $this;
        $self['brandID'] = $brandID;

        return $self;
    }

    public function withTermsOfService(string $termsOfService): self
    {
        $self = clone $this;
        $self['termsOfService'] = $termsOfService;

        return $self;
    }

    public function withPrivacyPolicy(?string $privacyPolicy): self
    {
        $self = clone $this;
        $self['privacyPolicy'] = $privacyPolicy;

        return $self;
    }

    public function withRefundPolicy(?string $refundPolicy): self
    {
        $self = clone $this;
        $self['refundPolicy'] = $refundPolicy;

        return $self;
    }
}
