<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\AuditLogs\AuditEntry;
use Dodopayments\Client;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Util;
use Dodopayments\ItemsCursorPagination;
use Dodopayments\RequestOptions;
use Dodopayments\SecurityHistory\SecurityHistoryListParams;
use Dodopayments\SecurityHistory\SecurityHistoryListParams\ActorType;
use Dodopayments\SecurityHistory\SecurityHistoryListParams\Mode;
use Dodopayments\SecurityHistory\SecurityHistoryListParams\Surface;
use Dodopayments\ServiceContracts\SecurityHistoryRawContract;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class SecurityHistoryRawService implements SecurityHistoryRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Gives one page of the Security History of the business, newest first.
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
     *   deviceID?: list<string>,
     *   ipAddress?: string,
     *   mode?: Mode|value-of<Mode>,
     *   pageSize?: int,
     *   surface?: list<Surface|value-of<Surface>>,
     * }|SecurityHistoryListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ItemsCursorPagination<AuditEntry>>
     *
     * @throws APIException
     */
    public function list(
        array|SecurityHistoryListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SecurityHistoryListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'security-history',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'actorType' => 'actor_type',
                    'actorUserID' => 'actor_user_id',
                    'createdAtGte' => 'created_at_gte',
                    'createdAtLte' => 'created_at_lte',
                    'credentialID' => 'credential_id',
                    'deviceID' => 'device_id',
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
