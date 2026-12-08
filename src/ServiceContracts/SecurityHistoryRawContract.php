<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts;

use Dodopayments\AuditLogs\AuditEntry;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\ItemsCursorPagination;
use Dodopayments\RequestOptions;
use Dodopayments\SecurityHistory\SecurityHistoryListParams;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
interface SecurityHistoryRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|SecurityHistoryListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ItemsCursorPagination<AuditEntry>>
     *
     * @throws APIException
     */
    public function list(
        array|SecurityHistoryListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
