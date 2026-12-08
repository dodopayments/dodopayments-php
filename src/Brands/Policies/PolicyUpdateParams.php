<?php

declare(strict_types=1);

namespace Dodopayments\Brands\Policies;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * Add a version of the policy links of a brand. The checkout shows these links when the
 * session has `require_terms_acceptance`. A request equal to the current links adds no version.
 *
 * @see Dodopayments\Services\Brands\PoliciesService::update()
 *
 * @phpstan-type PolicyUpdateParamsShape = array{
 *   termsOfService: string,
 *   privacyPolicy?: string|null,
 *   refundPolicy?: string|null,
 * }
 */
final class PolicyUpdateParams implements BaseModel
{
    /** @use SdkModel<PolicyUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * URL of the Terms of Service page. Only http and https URLs are valid.
     */
    #[Required('terms_of_service')]
    public string $termsOfService;

    /**
     * URL of the Privacy Policy page. Only http and https URLs are valid. An empty value is no
     * link.
     */
    #[Optional('privacy_policy', nullable: true)]
    public ?string $privacyPolicy;

    /**
     * URL of the Refund Policy page. Only http and https URLs are valid. An empty value is no
     * link.
     */
    #[Optional('refund_policy', nullable: true)]
    public ?string $refundPolicy;

    /**
     * `new PolicyUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * PolicyUpdateParams::with(termsOfService: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new PolicyUpdateParams)->withTermsOfService(...)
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

    /**
     * URL of the Terms of Service page. Only http and https URLs are valid.
     */
    public function withTermsOfService(string $termsOfService): self
    {
        $self = clone $this;
        $self['termsOfService'] = $termsOfService;

        return $self;
    }

    /**
     * URL of the Privacy Policy page. Only http and https URLs are valid. An empty value is no
     * link.
     */
    public function withPrivacyPolicy(?string $privacyPolicy): self
    {
        $self = clone $this;
        $self['privacyPolicy'] = $privacyPolicy;

        return $self;
    }

    /**
     * URL of the Refund Policy page. Only http and https URLs are valid. An empty value is no
     * link.
     */
    public function withRefundPolicy(?string $refundPolicy): self
    {
        $self = clone $this;
        $self['refundPolicy'] = $refundPolicy;

        return $self;
    }
}
