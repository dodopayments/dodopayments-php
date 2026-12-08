<?php

declare(strict_types=1);

namespace Dodopayments\AuditLogs\AuditEntry;

use Dodopayments\AuditLogs\AuditEntry\Actor\Type;
use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-type ActorShape = array{
 *   type: Type|value-of<Type>,
 *   credentialID?: string|null,
 *   credentialName?: string|null,
 *   customerID?: string|null,
 *   email?: string|null,
 *   name?: string|null,
 *   role?: string|null,
 * }
 */
final class Actor implements BaseModel
{
    /** @use SdkModel<ActorShape> */
    use SdkModel;

    /**
     * The type of the Actor of an Audit Entry.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * The ID of the API key or of the OAuth client.
     */
    #[Optional('credential_id', nullable: true)]
    public ?string $credentialID;

    #[Optional('credential_name', nullable: true)]
    public ?string $credentialName;

    #[Optional('customer_id', nullable: true)]
    public ?string $customerID;

    /**
     * For a `customer` Actor, the email of the customer.
     */
    #[Optional(nullable: true)]
    public ?string $email;

    #[Optional(nullable: true)]
    public ?string $name;

    #[Optional(nullable: true)]
    public ?string $role;

    /**
     * `new Actor()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Actor::with(type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Actor)->withType(...)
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
     * @param Type|value-of<Type> $type
     */
    public static function with(
        Type|string $type,
        ?string $credentialID = null,
        ?string $credentialName = null,
        ?string $customerID = null,
        ?string $email = null,
        ?string $name = null,
        ?string $role = null,
    ): self {
        $self = new self;

        $self['type'] = $type;

        null !== $credentialID && $self['credentialID'] = $credentialID;
        null !== $credentialName && $self['credentialName'] = $credentialName;
        null !== $customerID && $self['customerID'] = $customerID;
        null !== $email && $self['email'] = $email;
        null !== $name && $self['name'] = $name;
        null !== $role && $self['role'] = $role;

        return $self;
    }

    /**
     * The type of the Actor of an Audit Entry.
     *
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The ID of the API key or of the OAuth client.
     */
    public function withCredentialID(?string $credentialID): self
    {
        $self = clone $this;
        $self['credentialID'] = $credentialID;

        return $self;
    }

    public function withCredentialName(?string $credentialName): self
    {
        $self = clone $this;
        $self['credentialName'] = $credentialName;

        return $self;
    }

    public function withCustomerID(?string $customerID): self
    {
        $self = clone $this;
        $self['customerID'] = $customerID;

        return $self;
    }

    /**
     * For a `customer` Actor, the email of the customer.
     */
    public function withEmail(?string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    public function withRole(?string $role): self
    {
        $self = clone $this;
        $self['role'] = $role;

        return $self;
    }
}
