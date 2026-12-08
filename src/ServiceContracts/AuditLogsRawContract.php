<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts;

use Dodopayments\AuditLogs\AuditEntry;
use Dodopayments\AuditLogs\AuditLogListParams;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\ItemsCursorPagination;
use Dodopayments\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
interface AuditLogsRawContract
{
    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|AuditLogListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ItemsCursorPagination<AuditEntry>>
     *
     * @throws APIException
     */
    public function list(
        array|AuditLogListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
