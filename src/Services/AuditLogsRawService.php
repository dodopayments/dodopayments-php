<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\AuditLogs\AuditEntry;
use Dodopayments\AuditLogs\AuditLogListParams;
use Dodopayments\AuditLogs\AuditLogListParams\ActorType;
use Dodopayments\AuditLogs\AuditLogListParams\Status;
use Dodopayments\AuditLogs\AuditLogListParams\Surface;
use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\ItemsCursorPagination;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\AuditLogsRawContract;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class AuditLogsRawService implements AuditLogsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Gives one entry of the Audit Log, with its bodies and its headers.
     *
     * @param string $id The ID of the entry
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AuditEntry>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['audit-logs/%1$s', $id],
            options: $requestOptions,
            convert: AuditEntry::class,
        );
    }

    /**
     * @api
     *
     * Gives one page of the Audit Log of the business in the mode of the API key, newest first.
     *
     * @param array{
     *   action?: list<string>,
     *   actorType?: list<ActorType|value-of<ActorType>>,
     *   actorUserID?: list<string>,
     *   category?: list<string>,
     *   createdAtGte?: \DateTimeInterface,
     *   createdAtLte?: \DateTimeInterface,
     *   credentialID?: list<string>,
     *   cursor?: string,
     *   customerEmail?: string,
     *   httpMethod?: list<string>,
     *   ipAddress?: string,
     *   pageSize?: int,
     *   search?: string,
     *   status?: list<Status|value-of<Status>>,
     *   surface?: list<Surface|value-of<Surface>>,
     * }|AuditLogListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ItemsCursorPagination<AuditEntry>>
     *
     * @throws APIException
     */
    public function list(
        array|AuditLogListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = AuditLogListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'audit-logs',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'actorType' => 'actor_type',
                    'actorUserID' => 'actor_user_id',
                    'createdAtGte' => 'created_at_gte',
                    'createdAtLte' => 'created_at_lte',
                    'credentialID' => 'credential_id',
                    'customerEmail' => 'customer_email',
                    'httpMethod' => 'http_method',
                    'ipAddress' => 'ip_address',
                    'pageSize' => 'page_size',
                ],
            ),
            options: $options,
            convert: AuditEntry::class,
            page: ItemsCursorPagination::class,
        );
    }
}
