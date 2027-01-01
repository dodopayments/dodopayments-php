<?php

declare(strict_types=1);

namespace Dodopayments\Core;

use Dodopayments\Core\Contracts\BasePage;
use Dodopayments\Core\Exceptions\DodopaymentsException;
use Dodopayments\Core\Implementation\RawResponse;
use Dodopayments\WorkloadIdentity\TokenManager;
use Dodopayments\WorkloadIdentity\WorkloadIdentity;
use Symfony\Component\VarDumper\Cloner\AbstractCloner;

// dump() and dd() of Symfony and Laravel also show private properties. For these classes,
// they show the result of __debugInfo() only.
if (class_exists(AbstractCloner::class)) {
    foreach ([TokenManager::class, WorkloadIdentity::class, BaseClient::class, DodopaymentsException::class, BasePage::class, RawResponse::class] as $name) {
        // @phpstan-ignore-next-line method.notFound
        AbstractCloner::$defaultCasters[$name] = static fn (object $o): array => $o->__debugInfo();
    }
}
