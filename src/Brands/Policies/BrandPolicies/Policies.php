<?php

declare(strict_types=1);

namespace Dodopayments\Brands\Policies\BrandPolicies;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The policy links of one version.
 *
 * @phpstan-type PoliciesShape = array{
 *   termsOfService: string,
 *   privacyPolicy?: string|null,
 *   refundPolicy?: string|null,
 * }
 */
final class Policies implements BaseModel
{
    /** @use SdkModel<PoliciesShape> */
    use SdkModel;

    #[Required('terms_of_service')]
    public string $termsOfService;

    #[Optional('privacy_policy', nullable: true)]
    public ?string $privacyPolicy;

    #[Optional('refund_policy', nullable: true)]
    public ?string $refundPolicy;

    /**
     * `new Policies()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Policies::with(termsOfService: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Policies)->withTermsOfService(...)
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
        string $termsOfService,
        ?string $privacyPolicy = null,
        ?string $refundPolicy = null,
    ): self {
        $self = new self;

        $self['termsOfService'] = $termsOfService;

        null !== $privacyPolicy && $self['privacyPolicy'] = $privacyPolicy;
        null !== $refundPolicy && $self['refundPolicy'] = $refundPolicy;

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
