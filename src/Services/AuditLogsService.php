<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\AuditLogs\AuditEntry;
use Dodopayments\AuditLogs\AuditLogListParams\ActorType;
use Dodopayments\AuditLogs\AuditLogListParams\Status;
use Dodopayments\AuditLogs\AuditLogListParams\Surface;
use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\ItemsCursorPagination;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\AuditLogsContract;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class AuditLogsService implements AuditLogsContract
{
    /**
     * @api
     */
    public AuditLogsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new AuditLogsRawService($client);
    }

    /**
     * @api
     *
     * Gives one entry of the Audit Log, with its bodies and its headers.
     *
     * @param string $id The ID of the entry
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): AuditEntry {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($id, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Gives one page of the Audit Log of the business in the mode of the API key, newest first.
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
    ): ItemsCursorPagination {
        $params = Util::removeNulls(
            [
                'action' => $action,
                'actorType' => $actorType,
                'actorUserID' => $actorUserID,
                'category' => $category,
                'createdAtGte' => $createdAtGte,
                'createdAtLte' => $createdAtLte,
                'credentialID' => $credentialID,
                'cursor' => $cursor,
                'customerEmail' => $customerEmail,
                'httpMethod' => $httpMethod,
                'ipAddress' => $ipAddress,
                'pageSize' => $pageSize,
                'search' => $search,
                'status' => $status,
                'surface' => $surface,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
