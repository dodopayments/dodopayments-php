<?php

declare(strict_types=1);

namespace Dodopayments\Me;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-type MeCredentialShape = array{
 *   allowedCidrs: list<string>,
 *   scopes: list<string>,
 *   type: CredentialKind|value-of<CredentialKind>,
 *   id?: string|null,
 *   createdAt?: \DateTimeInterface|null,
 *   expiresAt?: \DateTimeInterface|null,
 *   name?: string|null,
 *   neverExpires?: bool|null,
 * }
 */
final class MeCredential implements BaseModel
{
    /** @use SdkModel<MeCredentialShape> */
    use SdkModel;

    /**
     * The IP ranges that can use the credential. Empty means no IP limit.
     *
     * @var list<string> $allowedCidrs
     */
    #[Required('allowed_cidrs', list: 'string')]
    public array $allowedCidrs;

    /** @var list<string> $scopes */
    #[Required(list: 'string')]
    public array $scopes;

    /**
     * The kind of credential that a bearer token is.
     *
     * @var value-of<CredentialKind> $type
     */
    #[Required(enum: CredentialKind::class)]
    public string $type;

    /**
     * The prefix of an API key, the grant ID of an OAuth token, or the token reference of
     * a workload token.
     */
    #[Optional(nullable: true)]
    public ?string $id;

    /**
     * Absent for an OAuth token and a workload token.
     */
    #[Optional('created_at', nullable: true)]
    public ?\DateTimeInterface $createdAt;

    /**
     * The time when the credential stops working.
     */
    #[Optional('expires_at', nullable: true)]
    public ?\DateTimeInterface $expiresAt;

    #[Optional(nullable: true)]
    public ?string $name;

    /**
     * True for an API key with no chosen expiry. Absent for an OAuth token and a workload
     * token.
     */
    #[Optional('never_expires', nullable: true)]
    public ?bool $neverExpires;

    /**
     * `new MeCredential()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MeCredential::with(allowedCidrs: ..., scopes: ..., type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MeCredential)->withAllowedCidrs(...)->withScopes(...)->withType(...)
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
     * @param list<string> $allowedCidrs
     * @param list<string> $scopes
     * @param CredentialKind|value-of<CredentialKind> $type
     */
    public static function with(
        array $allowedCidrs,
        array $scopes,
        CredentialKind|string $type,
        ?string $id = null,
        ?\DateTimeInterface $createdAt = null,
        ?\DateTimeInterface $expiresAt = null,
        ?string $name = null,
        ?bool $neverExpires = null,
    ): self {
        $self = new self;

        $self['allowedCidrs'] = $allowedCidrs;
        $self['scopes'] = $scopes;
        $self['type'] = $type;

        null !== $id && $self['id'] = $id;
        null !== $createdAt && $self['createdAt'] = $createdAt;
        null !== $expiresAt && $self['expiresAt'] = $expiresAt;
        null !== $name && $self['name'] = $name;
        null !== $neverExpires && $self['neverExpires'] = $neverExpires;

        return $self;
    }

    /**
     * The IP ranges that can use the credential. Empty means no IP limit.
     *
     * @param list<string> $allowedCidrs
     */
    public function withAllowedCidrs(array $allowedCidrs): self
    {
        $self = clone $this;
        $self['allowedCidrs'] = $allowedCidrs;

        return $self;
    }

    /**
     * @param list<string> $scopes
     */
    public function withScopes(array $scopes): self
    {
        $self = clone $this;
        $self['scopes'] = $scopes;

        return $self;
    }

    /**
     * The kind of credential that a bearer token is.
     *
     * @param CredentialKind|value-of<CredentialKind> $type
     */
    public function withType(CredentialKind|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The prefix of an API key, the grant ID of an OAuth token, or the token reference of
     * a workload token.
     */
    public function withID(?string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Absent for an OAuth token and a workload token.
     */
    public function withCreatedAt(?\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The time when the credential stops working.
     */
    public function withExpiresAt(?\DateTimeInterface $expiresAt): self
    {
        $self = clone $this;
        $self['expiresAt'] = $expiresAt;

        return $self;
    }

    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * True for an API key with no chosen expiry. Absent for an OAuth token and a workload
     * token.
     */
    public function withNeverExpires(?bool $neverExpires): self
    {
        $self = clone $this;
        $self['neverExpires'] = $neverExpires;

        return $self;
    }
}
