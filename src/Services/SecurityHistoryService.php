<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\AuditLogs\AuditEntry;
use Dodopayments\Client;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\ItemsCursorPagination;
use Dodopayments\RequestOptions;
use Dodopayments\SecurityHistory\SecurityHistoryListParams\ActorType;
use Dodopayments\SecurityHistory\SecurityHistoryListParams\Mode;
use Dodopayments\SecurityHistory\SecurityHistoryListParams\Surface;
use Dodopayments\ServiceContracts\SecurityHistoryContract;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class SecurityHistoryService implements SecurityHistoryContract
{
    /**
     * @api
     */
    public SecurityHistoryRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new SecurityHistoryRawService($client);
    }

    /**
     * @api
     *
     * Gives one page of the Security History of the business, newest first.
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
     * @param list<string> $deviceID a maximum of 50 values, each with a maximum of 256 characters
     * @param string $ipAddress a maximum of 256 characters
     * @param Mode|value-of<Mode> $mode Only the entries of this mode. With no value, the result has the entries of the two modes.
     * @param int $pageSize From 1 to 100. The default is 50.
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
        ?array $deviceID = null,
        ?string $ipAddress = null,
        Mode|string|null $mode = null,
        ?int $pageSize = null,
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
                'deviceID' => $deviceID,
                'ipAddress' => $ipAddress,
                'mode' => $mode,
                'pageSize' => $pageSize,
                'surface' => $surface,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
