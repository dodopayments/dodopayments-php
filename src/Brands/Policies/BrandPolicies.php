<?php

declare(strict_types=1);

namespace Dodopayments\Brands\Policies;

use Dodopayments\Brands\Policies\BrandPolicies\Policies;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The current version of the policy links of a brand.
 *
 * @phpstan-import-type PoliciesShape from \Dodopayments\Brands\Policies\BrandPolicies\Policies
 *
 * @phpstan-type BrandPoliciesShape = array{
 *   brandID: string,
 *   policies: Policies|PoliciesShape,
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class BrandPolicies implements BaseModel
{
    /** @use SdkModel<BrandPoliciesShape> */
    use SdkModel;

    /**
     * The brand of the links. The business id is the primary brand.
     */
    #[Required('brand_id')]
    public string $brandID;

    /**
     * The policy links of one version.
     */
    #[Required]
    public Policies $policies;

    /**
     * The time when this version was added.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new BrandPolicies()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BrandPolicies::with(brandID: ..., policies: ..., updatedAt: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BrandPolicies)->withBrandID(...)->withPolicies(...)->withUpdatedAt(...)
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
     * @param Policies|PoliciesShape $policies
     */
    public static function with(
        string $brandID,
        Policies|array $policies,
        \DateTimeInterface $updatedAt
    ): self {
        $self = new self;

        $self['brandID'] = $brandID;
        $self['policies'] = $policies;
        $self['updatedAt'] = $updatedAt;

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

    /**
     * The policy links of one version.
     *
     * @param Policies|PoliciesShape $policies
     */
    public function withPolicies(Policies|array $policies): self
    {
        $self = clone $this;
        $self['policies'] = $policies;

        return $self;
    }

    /**
     * The time when this version was added.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
