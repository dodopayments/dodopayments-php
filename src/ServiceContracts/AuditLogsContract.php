<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts;

use Dodopayments\AuditLogs\AuditEntry;
use Dodopayments\AuditLogs\AuditLogListParams\ActorType;
use Dodopayments\AuditLogs\AuditLogListParams\Status;
use Dodopayments\AuditLogs\AuditLogListParams\Surface;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\ItemsCursorPagination;
use Dodopayments\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
interface AuditLogsContract
{
    /**
     * @api
     *
     * @param string $id The ID of the entry
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): AuditEntry;

    /**
     * @api
     *
     * @param list<string> $action a maximum of 50 values, each with a maximum of 256 characters
     * @param list<ActorType|value-of<ActorType>> $actorType a maximum of 50 values
     * @param list<string> $actorUserID a maximum of 50 values, each with a maximum of 256 characters
     * @param list<string> $category a maximum of 50 values, each with a maximum of 256 characters
     * @param \DateTimeInterface $createdAtGte Only the entries at this time or later, in UTC. The default is 30 days before
     * `created_at_lte`.
     * @param \DateTimeInterface $createdAtLte Only the entries at this time or before, in UTC. The default is the current time.
     * @param list<string> $credentialID a maximum of 50 values, each with a maximum of 256 characters
     * @param string $cursor the `next_cursor` value of the page before
     * @param string $customerEmail Only the entries of the customer with this email. A maximum of 256 characters.
     * @param list<string> $httpMethod For example `POST`. A maximum of 50 values, each with a maximum of 256 characters.
     * @param string $ipAddress a maximum of 256 characters
     * @param int $pageSize From 1 to 100. The default is 50.
     * @param string $search an object ID or a request ID, with a maximum of 256 characters
     * @param list<Status|value-of<Status>> $status a maximum of 50 values
     * @param list<Surface|value-of<Surface>> $surface a maximum of 50 values
     * @param RequestOpts|null $requestOptions
     *
     * @return ItemsCursorPagination<AuditEntry>
     *
     * @throws APIException
     */
    public function list(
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
        RequestOptions|array|null $requestOptions = null,
    ): ItemsCursorPagination;
}
