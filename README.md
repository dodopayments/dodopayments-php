# Dodo Payments PHP API library

The Dodo Payments PHP library provides convenient access to the Dodo Payments REST API from any PHP 8.1.0+ application.

## Documentation

The REST API documentation can be found on [docs.dodopayments.com](https://docs.dodopayments.com/api-reference/introduction).

## Installation

<!-- x-release-please-start-version -->

```
composer require "dodopayments/client 6.43.3" guzzlehttp/guzzle
```

<!-- x-release-please-end -->

The library needs an HTTP client, and this command also installs Guzzle. You can leave it out if your project has another PSR-18 client and PSR-17 factories, for example `symfony/http-client` and `nyholm/psr7`.

## Usage

This library uses named parameters to specify optional arguments.
Parameters with a default value must be set by name.

```php
<?php

use Dodopayments\Client;

$client = new Client(
  bearerToken: getenv('DODO_PAYMENTS_API_KEY') ?: 'My Bearer Token',
  environment: 'test_mode',
);

$checkoutSessionResponse = $client->checkoutSessions->create(
  productCart: [['productID' => 'pdt_example', 'quantity' => 1]]
);

var_dump($checkoutSessionResponse->sessionID);
```

### Value Objects

It is recommended to use the static `with` constructor `CheckoutAddon::with(addonID: 'addon_id', ...)`
and named parameters to initialize value objects.

However, builders are also provided `(new CheckoutAddon)->withAddonID('addon_id')`.

### Clear a field

In an update, a parameter that is `null` is not sent, and the field keeps its value. To clear a field, use `Clear::Field`:

```php
<?php

use Dodopayments\Clear;

$subscription = $client->subscriptions->update(
  'sub_Iuaq622bbmmfOGrVTqdXv', customerBusinessName: Clear::Field
);
```

It also works inside an array.

### Pagination

List methods in the Dodo Payments API are paginated.

This library provides auto-paginating iterators with each list response, so you do not have to request successive pages manually:

```php
<?php

use Dodopayments\Client;

$client = new Client(
  bearerToken: getenv('DODO_PAYMENTS_API_KEY') ?: 'My Bearer Token',
  environment: 'test_mode',
);

$page = $client->payments->list();

var_dump($page);

// fetch items from the current page
foreach ($page->getItems() as $item) {
  var_dump($item->brandID);
}
// make additional network requests to fetch items from all pages, including and after the current page
foreach ($page->pagingEachItem() as $item) {
  var_dump($item->brandID);
}
```

### Handling errors

When the library is unable to connect to the API, or if the API returns a non-success status code (i.e., 4xx or 5xx response), a subclass of `Dodopayments\Core\Exceptions\APIException` will be thrown:

```php
<?php

use Dodopayments\Core\Exceptions\APIConnectionException;
use Dodopayments\Core\Exceptions\RateLimitException;
use Dodopayments\Core\Exceptions\APIStatusException;

try {
  $checkoutSessionResponse = $client->checkoutSessions->create(
    productCart: [['productID' => 'pdt_example', 'quantity' => 1]]
  );
} catch (APIConnectionException $e) {
  echo "The server could not be reached", PHP_EOL;
  var_dump($e->getPrevious());
} catch (RateLimitException $e) {
  echo "A 429 status code was received; we should back off a bit.", PHP_EOL;
} catch (APIStatusException $e) {
  echo "Another non-200-range status code was received", PHP_EOL;
  echo $e->errorCode, PHP_EOL; // the code of the API error, for example NOT_FOUND
  echo $e->getMessage();
}
```

The `errorCode` of an exception is the code of the API error, for example `NOT_FOUND`. It is `null` if the response has no code.

Error codes are as follows:

| Cause            | Error Type                     |
| ---------------- | ------------------------------ |
| HTTP 400         | `BadRequestException`          |
| HTTP 401         | `AuthenticationException`      |
| HTTP 403         | `PermissionDeniedException`    |
| HTTP 404         | `NotFoundException`            |
| HTTP 409         | `ConflictException`            |
| HTTP 422         | `UnprocessableEntityException` |
| HTTP 429         | `RateLimitException`           |
| HTTP >= 500      | `InternalServerException`      |
| Other HTTP error | `APIStatusException`           |
| Timeout          | `APITimeoutException`          |
| Network error    | `APIConnectionException`       |

### Retries

Certain errors will be automatically retried 2 times by default, with a short exponential backoff.

Connection errors (for example, due to a network connectivity problem), 408 Request Timeout, 409 Conflict, 429 Rate Limit, >=500 Internal errors, and timeouts will all be retried by default.

You can use the `maxRetries` option to configure or disable this:

```php
<?php

use Dodopayments\Client;

// Configure the default for all requests:
$client = new Client(requestOptions: ['maxRetries' => 0]);

// Or, configure per-request:
$result = $client->checkoutSessions->create(
  productCart: [['productID' => 'pdt_example', 'quantity' => 1]],
  requestOptions: ['maxRetries' => 5],
);
```

### Timeouts

By default, requests will time out after 60 seconds. You can use the `timeout` option to configure this:

```php
<?php

use Dodopayments\Client;

// Configure the default for all requests:
$client = new Client(requestOptions: ['timeout' => 20]);

// Or, configure per-request:
$result = $client->checkoutSessions->create(
  productCart: [['productID' => 'pdt_example', 'quantity' => 1]],
  requestOptions: ['timeout' => 5],
);
```

On timeout, `APITimeoutException` is thrown. Note that requests that time out are retried by default.

The option applies to the Guzzle or Symfony client that the library finds in your project. If you set your own `transporter`, set the timeout on that client.

### Workload identity

The client can use workload identity federation instead of an API key.
It exchanges a JWT from your workload for a short-lived access token.
It keeps the token in a cache and gets a new token when 5 minutes or less remain.

```php
<?php

use Dodopayments\Client;
use Dodopayments\WorkloadIdentity\Providers;
use Dodopayments\WorkloadIdentity\WorkloadIdentity;

$client = new Client(
  workloadIdentity: new WorkloadIdentity(
    provider: Providers::githubActions(),
    identityProviderId: 'wip_...',
  ),
);

// At the end of the job, revoke the access token:
$client->workloadIdentity?->revoke();
```

The token sources are `githubActions()`, `gitlab()`, `terraformCloud()`, `gcp()`, `vercel()`, `kubernetes()`, `file()`, `aws($fn)`, `static($token)` and `auto()`. `vercel()` gets a Vercel OIDC token with the Dodo Payments audience from the Vercel token endpoint.
If you do not set `bearerToken` or `workloadIdentity`, and `DODO_PAYMENTS_API_KEY` is not set, the client uses `DODO_PAYMENTS_IDENTITY_PROVIDER_ID` and `Providers::auto()`.
You cannot set `bearerToken` and `workloadIdentity` together.

## Advanced concepts

### Making custom or undocumented requests

#### Undocumented properties

You can send undocumented parameters to any endpoint, and read undocumented response properties, like so:

Note: the `extra*` parameters of the same name overrides the documented parameters.

```php
<?php

$checkoutSessionResponse = $client->checkoutSessions->create(
  productCart: [['productID' => 'pdt_example', 'quantity' => 1]],
  requestOptions: [
    'extraQueryParams' => ['my_query_parameter' => 'value'],
    'extraBodyParams' => ['my_body_parameter' => 'value'],
    'extraHeaders' => ['my-header' => 'value'],
  ],
);
```

If a property has more than one possible model, and the API sends a `type` that this version of the library does not know, the property can be an array.

#### Undocumented request params

If you want to explicitly send an extra param, you can do so with `extraQueryParams`, `extraBodyParams`, and `extraHeaders` under the `requestOptions:` parameter when making a request, as seen in the examples above.

#### Undocumented endpoints

To make requests to undocumented endpoints while retaining the benefit of auth, retries, and so on, you can make requests using `$client->request`, like so:

```php
<?php

$response = $client->request(
  method: "post",
  path: '/undocumented/endpoint',
  query: ['dog' => 'woof'],
  headers: ['useful-header' => 'interesting-value'],
  body: ['hello' => 'world']
);
```

## Versioning

This package follows [SemVer](https://semver.org/spec/v2.0.0.html) conventions. As the library is in initial development and has a major version of `0`, APIs may change at any time.

This package considers improvements to the (non-runtime) PHPDoc type definitions to be non-breaking changes.

## Requirements

PHP 8.1.0 or higher. The release after this one needs PHP 8.3 or higher.

## Contributing

See [the contributing documentation](https://github.com/dodopayments/dodopayments-php/tree/main/CONTRIBUTING.md).
