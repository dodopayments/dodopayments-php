<?php

declare(strict_types=1);

namespace Dodopayments\AuditLogs;

use Dodopayments\AuditLogs\AuditEntry\Actor;
use Dodopayments\AuditLogs\AuditEntry\Context;
use Dodopayments\AuditLogs\AuditEntry\Device;
use Dodopayments\AuditLogs\AuditEntry\Error;
use Dodopayments\AuditLogs\AuditEntry\IP;
use Dodopayments\AuditLogs\AuditEntry\Log;
use Dodopayments\AuditLogs\AuditEntry\Request;
use Dodopayments\AuditLogs\AuditEntry\Response;
use Dodopayments\AuditLogs\AuditEntry\Status;
use Dodopayments\AuditLogs\AuditEntry\Surface;
use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * One Audit Entry. A text field with no value is null.
 *
 * @phpstan-import-type ActorShape from \Dodopayments\AuditLogs\AuditEntry\Actor
 * @phpstan-import-type ContextShape from \Dodopayments\AuditLogs\AuditEntry\Context
 * @phpstan-import-type DeviceShape from \Dodopayments\AuditLogs\AuditEntry\Device
 * @phpstan-import-type IPShape from \Dodopayments\AuditLogs\AuditEntry\IP
 * @phpstan-import-type RequestShape from \Dodopayments\AuditLogs\AuditEntry\Request
 * @phpstan-import-type ErrorShape from \Dodopayments\AuditLogs\AuditEntry\Error
 * @phpstan-import-type ResponseShape from \Dodopayments\AuditLogs\AuditEntry\Response
 *
 * @phpstan-type AuditEntryShape = array{
 *   id: string,
 *   action: string,
 *   actor: Actor|ActorShape,
 *   category: string,
 *   changes: mixed,
 *   context: Context|ContextShape,
 *   createdAt: \DateTimeInterface,
 *   device: Device|DeviceShape,
 *   ip: IP|IPShape,
 *   log: Log|value-of<Log>,
 *   objectIDs: list<string>,
 *   request: Request|RequestShape,
 *   status: Status|value-of<Status>,
 *   summary: string,
 *   surface: Surface|value-of<Surface>,
 *   error?: null|Error|ErrorShape,
 *   response?: null|Response|ResponseShape,
 * }
 */
final class AuditEntry implements BaseModel
{
    /** @use SdkModel<AuditEntryShape> */
    use SdkModel;

    #[Required]
    public string $id;

    /**
     * The name of the operation, for example `create_refund`.
     */
    #[Required]
    public string $action;

    #[Required]
    public Actor $actor;

    #[Required]
    public string $category;

    /**
     * The fields that the action changed, each with its value before and after.
     */
    #[Required]
    public mixed $changes;

    #[Required]
    public Context $context;

    /**
     * The time of the request or of the event, in UTC.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    #[Required]
    public Device $device;

    /**
     * The client IP address and its location.
     */
    #[Required]
    public IP $ip;

    /**
     * The log that holds an Audit Entry.
     *
     * @var value-of<Log> $log
     */
    #[Required(enum: Log::class)]
    public string $log;

    /**
     * The IDs of the objects of the action.
     *
     * @var list<string> $objectIDs
     */
    #[Required('object_ids', list: 'string')]
    public array $objectIDs;

    #[Required]
    public Request $request;

    /**
     * The status that a read shows. The table stores `interrupted` as `pending`.
     *
     * @var value-of<Status> $status
     */
    #[Required(enum: Status::class)]
    public string $status;

    /**
     * One sentence that gives the action of the Actor.
     */
    #[Required]
    public string $summary;

    /**
     * The Surface of an Audit Entry.
     *
     * @var value-of<Surface> $surface
     */
    #[Required(enum: Surface::class)]
    public string $surface;

    /**
     * Null for an entry with no error.
     */
    #[Optional(nullable: true)]
    public ?Error $error;

    /**
     * Null for an entry with no recorded response.
     */
    #[Optional(nullable: true)]
    public ?Response $response;

    /**
     * `new AuditEntry()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AuditEntry::with(
     *   id: ...,
     *   action: ...,
     *   actor: ...,
     *   category: ...,
     *   changes: ...,
     *   context: ...,
     *   createdAt: ...,
     *   device: ...,
     *   ip: ...,
     *   log: ...,
     *   objectIDs: ...,
     *   request: ...,
     *   status: ...,
     *   summary: ...,
     *   surface: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AuditEntry)
     *   ->withID(...)
     *   ->withAction(...)
     *   ->withActor(...)
     *   ->withCategory(...)
     *   ->withChanges(...)
     *   ->withContext(...)
     *   ->withCreatedAt(...)
     *   ->withDevice(...)
     *   ->withIP(...)
     *   ->withLog(...)
     *   ->withObjectIDs(...)
     *   ->withRequest(...)
     *   ->withStatus(...)
     *   ->withSummary(...)
     *   ->withSurface(...)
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
     * @param Actor|ActorShape $actor
     * @param Context|ContextShape $context
     * @param Device|DeviceShape $device
     * @param IP|IPShape $ip
     * @param Log|value-of<Log> $log
     * @param list<string> $objectIDs
     * @param Request|RequestShape $request
     * @param Status|value-of<Status> $status
     * @param Surface|value-of<Surface> $surface
     * @param Error|ErrorShape|null $error
     * @param Response|ResponseShape|null $response
     */
    public static function with(
        string $id,
        string $action,
        Actor|array $actor,
        string $category,
        mixed $changes,
        Context|array $context,
        \DateTimeInterface $createdAt,
        Device|array $device,
        IP|array $ip,
        Log|string $log,
        array $objectIDs,
        Request|array $request,
        Status|string $status,
        string $summary,
        Surface|string $surface,
        Error|array|null $error = null,
        Response|array|null $response = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['action'] = $action;
        $self['actor'] = $actor;
        $self['category'] = $category;
        $self['changes'] = $changes;
        $self['context'] = $context;
        $self['createdAt'] = $createdAt;
        $self['device'] = $device;
        $self['ip'] = $ip;
        $self['log'] = $log;
        $self['objectIDs'] = $objectIDs;
        $self['request'] = $request;
        $self['status'] = $status;
        $self['summary'] = $summary;
        $self['surface'] = $surface;

        null !== $error && $self['error'] = $error;
        null !== $response && $self['response'] = $response;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The name of the operation, for example `create_refund`.
     */
    public function withAction(string $action): self
    {
        $self = clone $this;
        $self['action'] = $action;

        return $self;
    }

    /**
     * @param Actor|ActorShape $actor
     */
    public function withActor(Actor|array $actor): self
    {
        $self = clone $this;
        $self['actor'] = $actor;

        return $self;
    }

    public function withCategory(string $category): self
    {
        $self = clone $this;
        $self['category'] = $category;

        return $self;
    }

    /**
     * The fields that the action changed, each with its value before and after.
     */
    public function withChanges(mixed $changes): self
    {
        $self = clone $this;
        $self['changes'] = $changes;

        return $self;
    }

    /**
     * @param Context|ContextShape $context
     */
    public function withContext(Context|array $context): self
    {
        $self = clone $this;
        $self['context'] = $context;

        return $self;
    }

    /**
     * The time of the request or of the event, in UTC.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * @param Device|DeviceShape $device
     */
    public function withDevice(Device|array $device): self
    {
        $self = clone $this;
        $self['device'] = $device;

        return $self;
    }

    /**
     * The client IP address and its location.
     *
     * @param IP|IPShape $ip
     */
    public function withIP(IP|array $ip): self
    {
        $self = clone $this;
        $self['ip'] = $ip;

        return $self;
    }

    /**
     * The log that holds an Audit Entry.
     *
     * @param Log|value-of<Log> $log
     */
    public function withLog(Log|string $log): self
    {
        $self = clone $this;
        $self['log'] = $log;

        return $self;
    }

    /**
     * The IDs of the objects of the action.
     *
     * @param list<string> $objectIDs
     */
    public function withObjectIDs(array $objectIDs): self
    {
        $self = clone $this;
        $self['objectIDs'] = $objectIDs;

        return $self;
    }

    /**
     * @param Request|RequestShape $request
     */
    public function withRequest(Request|array $request): self
    {
        $self = clone $this;
        $self['request'] = $request;

        return $self;
    }

    /**
     * The status that a read shows. The table stores `interrupted` as `pending`.
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * One sentence that gives the action of the Actor.
     */
    public function withSummary(string $summary): self
    {
        $self = clone $this;
        $self['summary'] = $summary;

        return $self;
    }

    /**
     * The Surface of an Audit Entry.
     *
     * @param Surface|value-of<Surface> $surface
     */
    public function withSurface(Surface|string $surface): self
    {
        $self = clone $this;
        $self['surface'] = $surface;

        return $self;
    }

    /**
     * Null for an entry with no error.
     *
     * @param Error|ErrorShape|null $error
     */
    public function withError(Error|array|null $error): self
    {
        $self = clone $this;
        $self['error'] = $error;

        return $self;
    }

    /**
     * Null for an entry with no recorded response.
     *
     * @param Response|ResponseShape|null $response
     */
    public function withResponse(Response|array|null $response): self
    {
        $self = clone $this;
        $self['response'] = $response;

        return $self;
    }
}
