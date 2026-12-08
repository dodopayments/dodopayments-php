<?php

declare(strict_types=1);

namespace Dodopayments\AuditLogs;

use Dodopayments\AuditLogs\AuditLogListParams\ActorType;
use Dodopayments\AuditLogs\AuditLogListParams\Status;
use Dodopayments\AuditLogs\AuditLogListParams\Surface;
use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Concerns\SdkParams;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * Gives one page of the Audit Log of the business in the mode of the API key, newest first.
 *
 * @see Dodopayments\Services\AuditLogsService::list()
 *
 * @phpstan-type AuditLogListParamsShape = array{
 *   action?: list<string>|null,
 *   actorType?: list<ActorType|value-of<ActorType>>|null,
 *   actorUserID?: list<string>|null,
 *   category?: list<string>|null,
 *   createdAtGte?: \DateTimeInterface|null,
 *   createdAtLte?: \DateTimeInterface|null,
 *   credentialID?: list<string>|null,
 *   cursor?: string|null,
 *   customerEmail?: string|null,
 *   httpMethod?: list<string>|null,
 *   ipAddress?: string|null,
 *   pageSize?: int|null,
 *   search?: string|null,
 *   status?: list<Status|value-of<Status>>|null,
 *   surface?: list<Surface|value-of<Surface>>|null,
 * }
 */
final class AuditLogListParams implements BaseModel
{
    /** @use SdkModel<AuditLogListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * A maximum of 50 values, each with a maximum of 256 characters.
     *
     * @var list<string>|null $action
     */
    #[Optional(list: 'string')]
    public ?array $action;

    /**
     * A maximum of 50 values.
     *
     * @var list<value-of<ActorType>>|null $actorType
     */
    #[Optional(list: ActorType::class)]
    public ?array $actorType;

    /**
     * A maximum of 50 values, each with a maximum of 256 characters.
     *
     * @var list<string>|null $actorUserID
     */
    #[Optional(list: 'string')]
    public ?array $actorUserID;

    /**
     * A maximum of 50 values, each with a maximum of 256 characters.
     *
     * @var list<string>|null $category
     */
    #[Optional(list: 'string')]
    public ?array $category;

    /**
     * Only the entries at this time or later, in UTC. The default is 30 days before
     * `created_at_lte`.
     */
    #[Optional]
    public ?\DateTimeInterface $createdAtGte;

    /**
     * Only the entries at this time or before, in UTC. The default is the current time.
     */
    #[Optional]
    public ?\DateTimeInterface $createdAtLte;

    /**
     * A maximum of 50 values, each with a maximum of 256 characters.
     *
     * @var list<string>|null $credentialID
     */
    #[Optional(list: 'string')]
    public ?array $credentialID;

    /**
     * The `next_cursor` value of the page before.
     */
    #[Optional]
    public ?string $cursor;

    /**
     * Only the entries of the customer with this email. A maximum of 256 characters.
     */
    #[Optional]
    public ?string $customerEmail;

    /**
     * For example `POST`. A maximum of 50 values, each with a maximum of 256 characters.
     *
     * @var list<string>|null $httpMethod
     */
    #[Optional(list: 'string')]
    public ?array $httpMethod;

    /**
     * A maximum of 256 characters.
     */
    #[Optional]
    public ?string $ipAddress;

    /**
     * From 1 to 100. The default is 50.
     */
    #[Optional]
    public ?int $pageSize;

    /**
     * An object ID or a request ID, with a maximum of 256 characters.
     */
    #[Optional]
    public ?string $search;

    /**
     * A maximum of 50 values.
     *
     * @var list<value-of<Status>>|null $status
     */
    #[Optional(list: Status::class)]
    public ?array $status;

    /**
     * A maximum of 50 values.
     *
     * @var list<value-of<Surface>>|null $surface
     */
    #[Optional(list: Surface::class)]
    public ?array $surface;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $action
     * @param list<ActorType|value-of<ActorType>>|null $actorType
     * @param list<string>|null $actorUserID
     * @param list<string>|null $category
     * @param list<string>|null $credentialID
     * @param list<string>|null $httpMethod
     * @param list<Status|value-of<Status>>|null $status
     * @param list<Surface|value-of<Surface>>|null $surface
     */
    public static function with(
        ?array $action = null,
        ?array $actorType = null,
        ?array $actorUserID = null,
        ?array $category = null,
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        ?array $credentialID = null,
        ?string $cursor = null,
        ?string $customerEmail = null,
        ?array $httpMethod = null,
        ?string $ipAddress = null,
        ?int $pageSize = null,
        ?string $search = null,
        ?array $status = null,
        ?array $surface = null,
    ): self {
        $self = new self;

        null !== $action && $self['action'] = $action;
        null !== $actorType && $self['actorType'] = $actorType;
        null !== $actorUserID && $self['actorUserID'] = $actorUserID;
        null !== $category && $self['category'] = $category;
        null !== $createdAtGte && $self['createdAtGte'] = $createdAtGte;
        null !== $createdAtLte && $self['createdAtLte'] = $createdAtLte;
        null !== $credentialID && $self['credentialID'] = $credentialID;
        null !== $cursor && $self['cursor'] = $cursor;
        null !== $customerEmail && $self['customerEmail'] = $customerEmail;
        null !== $httpMethod && $self['httpMethod'] = $httpMethod;
        null !== $ipAddress && $self['ipAddress'] = $ipAddress;
        null !== $pageSize && $self['pageSize'] = $pageSize;
        null !== $search && $self['search'] = $search;
        null !== $status && $self['status'] = $status;
        null !== $surface && $self['surface'] = $surface;

        return $self;
    }

    /**
     * A maximum of 50 values, each with a maximum of 256 characters.
     *
     * @param list<string> $action
     */
    public function withAction(array $action): self
    {
        $self = clone $this;
        $self['action'] = $action;

        return $self;
    }

    /**
     * A maximum of 50 values.
     *
     * @param list<ActorType|value-of<ActorType>> $actorType
     */
    public function withActorType(array $actorType): self
    {
        $self = clone $this;
        $self['actorType'] = $actorType;

        return $self;
    }

    /**
     * A maximum of 50 values, each with a maximum of 256 characters.
     *
     * @param list<string> $actorUserID
     */
    public function withActorUserID(array $actorUserID): self
    {
        $self = clone $this;
        $self['actorUserID'] = $actorUserID;

        return $self;
    }

    /**
     * A maximum of 50 values, each with a maximum of 256 characters.
     *
     * @param list<string> $category
     */
    public function withCategory(array $category): self
    {
        $self = clone $this;
        $self['category'] = $category;

        return $self;
    }

    /**
     * Only the entries at this time or later, in UTC. The default is 30 days before
     * `created_at_lte`.
     */
    public function withCreatedAtGte(\DateTimeInterface $createdAtGte): self
    {
        $self = clone $this;
        $self['createdAtGte'] = $createdAtGte;

        return $self;
    }

    /**
     * Only the entries at this time or before, in UTC. The default is the current time.
     */
    public function withCreatedAtLte(\DateTimeInterface $createdAtLte): self
    {
        $self = clone $this;
        $self['createdAtLte'] = $createdAtLte;

        return $self;
    }

    /**
     * A maximum of 50 values, each with a maximum of 256 characters.
     *
     * @param list<string> $credentialID
     */
    public function withCredentialID(array $credentialID): self
    {
        $self = clone $this;
        $self['credentialID'] = $credentialID;

        return $self;
    }

    /**
     * The `next_cursor` value of the page before.
     */
    public function withCursor(string $cursor): self
    {
        $self = clone $this;
        $self['cursor'] = $cursor;

        return $self;
    }

    /**
     * Only the entries of the customer with this email. A maximum of 256 characters.
     */
    public function withCustomerEmail(string $customerEmail): self
    {
        $self = clone $this;
        $self['customerEmail'] = $customerEmail;

        return $self;
    }

    /**
     * For example `POST`. A maximum of 50 values, each with a maximum of 256 characters.
     *
     * @param list<string> $httpMethod
     */
    public function withHTTPMethod(array $httpMethod): self
    {
        $self = clone $this;
        $self['httpMethod'] = $httpMethod;

        return $self;
    }

    /**
     * A maximum of 256 characters.
     */
    public function withIPAddress(string $ipAddress): self
    {
        $self = clone $this;
        $self['ipAddress'] = $ipAddress;

        return $self;
    }

    /**
     * From 1 to 100. The default is 50.
     */
    public function withPageSize(int $pageSize): self
    {
        $self = clone $this;
        $self['pageSize'] = $pageSize;

        return $self;
    }

    /**
     * An object ID or a request ID, with a maximum of 256 characters.
     */
    public function withSearch(string $search): self
    {
        $self = clone $this;
        $self['search'] = $search;

        return $self;
    }

    /**
     * A maximum of 50 values.
     *
     * @param list<Status|value-of<Status>> $status
     */
    public function withStatus(array $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * A maximum of 50 values.
     *
     * @param list<Surface|value-of<Surface>> $surface
     */
    public function withSurface(array $surface): self
    {
        $self = clone $this;
        $self['surface'] = $surface;

        return $self;
    }
}
