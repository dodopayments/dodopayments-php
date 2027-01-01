<?php

declare(strict_types=1);

namespace Dodopayments\Core;

use Dodopayments\Core\Contracts\BasePage;
use Dodopayments\Core\Contracts\BaseResponse;
use Dodopayments\Core\Contracts\BaseStream;
use Dodopayments\Core\Conversion\Contracts\Converter;
use Dodopayments\Core\Conversion\Contracts\ConverterSource;
use Dodopayments\Core\Exceptions\APIConnectionException;
use Dodopayments\Core\Exceptions\APIStatusException;
use Dodopayments\Core\Exceptions\APITimeoutException;
use Dodopayments\Core\Implementation\RawResponse;
use Dodopayments\Core\Implementation\TimeoutHttpClient;
use Dodopayments\RequestOptions;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\UriInterface;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 *
 * @phpstan-type NormalizedRequest = array{
 *   method: string,
 *   path: string,
 *   query: array<string,mixed>,
 *   headers: array<string,string|null|list<string>>,
 *   body: mixed,
 * }
 */
abstract class BaseClient implements \JsonSerializable
{
    protected UriInterface $baseUrl;

    /**
     * @internal
     *
     * @param array<string,string|int|list<string|int>|null> $headers
     */
    public function __construct(
        #[\SensitiveParameter]
        protected array $headers,
        string $baseUrl,
        protected ?string $idempotencyHeader = null,
        protected RequestOptions $options = new RequestOptions,
    ) {
        assert(!is_null($this->options->uriFactory));
        $this->baseUrl = $this->options->uriFactory->createUri($baseUrl);
    }

    /**
     * @internal
     *
     * Dumps show these settings only. The other properties hold the credentials.
     *
     * @return array<string,mixed>
     */
    public function __debugInfo(): array
    {
        return [
            'baseUrl' => (string) $this->baseUrl,
            'timeout' => $this->options->timeout ?? RequestOptions::DEFAULTS['timeout'],
            'maxRetries' => $this->options->maxRetries ?? RequestOptions::DEFAULTS['maxRetries'],
        ];
    }

    /**
     * @param string|list<mixed> $path
     * @param array<string,mixed> $query
     * @param array<string,mixed> $headers
     * @param string|int|list<string|int>|null $unwrap
     * @param class-string<BasePage<mixed>>|null $page
     * @param class-string<BaseStream<mixed>>|null $stream
     * @param RequestOptions|array<string,mixed>|null $options
     *
     * @return BaseResponse<mixed>
     */
    public function request(
        string $method,
        string|array $path,
        array $query = [],
        #[\SensitiveParameter]
        array $headers = [],
        mixed $body = null,
        string|int|array|null $unwrap = null,
        string|Converter|ConverterSource|null $convert = null,
        ?string $page = null,
        ?string $stream = null,
        RequestOptions|array|null $options = [],
    ): BaseResponse {
        [$req, $opts] = $this->buildRequest(
            method: $method,
            // @phpstan-ignore argument.type
            path: $path,
            query: $query,
            // @phpstan-ignore argument.type
            headers: $headers,
            body: $body,
            // @phpstan-ignore argument.type
            opts: $options,
        );
        ['method' => $method, 'path' => $uri, 'headers' => $headers, 'body' => $data] = $req;
        assert(!is_null($opts->requestFactory));

        $request = $opts->requestFactory->createRequest($method, uri: $uri);
        $request = Util::withSetHeaders($request, headers: $headers);
        $request = $this->transformRequest($request);

        // @phpstan-ignore-next-line argument.type
        $rsp = $this->sendRequest($opts, req: $request, data: $data, redirectCount: 0, retryCount: 0);

        // @phpstan-ignore-next-line argument.type
        return new RawResponse(client: $this, request: $request, response: $rsp, options: $opts, requestInfo: $req, unwrap: $unwrap, stream: $stream, page: $page, convert: $convert ?? 'null');
    }

    /**
     * @internal
     *
     * @return array<string,mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->__debugInfo();
    }

    /**
     * @internal
     */
    protected function generateIdempotencyKey(): string
    {
        $hex = bin2hex(random_bytes(32));

        return "stainless-php-retry-{$hex}";
    }

    /**
     * @internal
     *
     * @param string|list<string> $path
     * @param array<string,mixed> $query
     * @param array<string,string|int|list<string|int>|null> $headers
     * @param RequestOpts|null $opts
     *
     * @return array{NormalizedRequest, RequestOptions}
     */
    protected function buildRequest(
        string $method,
        string|array $path,
        array $query,
        #[\SensitiveParameter]
        array $headers,
        mixed $body,
        RequestOptions|array|null $opts,
    ): array {
        $options = RequestOptions::parse($this->options, $opts);

        $parsedPath = Util::parsePath($path);

        /** @var array<string,mixed> $mergedQuery */
        $mergedQuery = [...$query, ...($options->extraQueryParams ?? [])];
        $uri = Util::joinUri($this->baseUrl, path: $parsedPath, query: $mergedQuery)->__toString();

        /** @var array<string,string|list<string>|null> $mergedHeaders */
        $mergedHeaders = $this->mergeHeaders($this->headers, $headers, $options->extraHeaders ?? []);
        if ($this->idempotencyHeader && 'GET' !== strtoupper($method) && !isset(array_change_key_case($mergedHeaders)[strtolower($this->idempotencyHeader)])) {
            $mergedHeaders[$this->idempotencyHeader] = $this->generateIdempotencyKey();
        }

        $extraBody = $options->extraBodyParams ?? null;
        if (is_array($extraBody) && 'GET' !== strtoupper($method) && (is_null($body) || is_array($body) || $body instanceof \stdClass)) {
            $body = (object) [...(array) $body, ...$extraBody];
        }

        $req = ['method' => strtoupper($method), 'path' => $uri, 'query' => $mergedQuery, 'headers' => $mergedHeaders, 'body' => $body];

        return [$req, $options];
    }

    /**
     * @internal
     *
     * An idempotency key that is empty or null counts as not set
     *
     * @param array<string,mixed> $headers
     *
     * @return array<string,mixed>
     */
    protected function mergeHeaders(
        #[\SensitiveParameter]
        array ...$headers
    ): array {
        $isSet = fn (mixed $value, int|string $name): bool => !in_array($value, [null, '', []], strict: true) || 0 !== strcasecmp((string) $name, (string) $this->idempotencyHeader);

        return array_merge(...array_map(static fn (array $h) => array_filter($h, $isSet, ARRAY_FILTER_USE_BOTH), $headers));
    }

    protected function transformRequest(
        RequestInterface $request
    ): RequestInterface {
        return $request;
    }

    /**
     * @internal
     */
    protected function followRedirect(
        ResponseInterface $rsp,
        #[\SensitiveParameter]
        RequestInterface $req
    ): RequestInterface {
        $location = $rsp->getHeaderLine('Location');
        if (!$location) {
            throw new APIConnectionException($req, message: 'Redirection without Location header');
        }

        $from = $req->getUri();
        $uri = Util::joinUri($from, path: $location);
        if ([$uri->getScheme(), $uri->getHost(), $uri->getPort()] !== [$from->getScheme(), $from->getHost(), $from->getPort()]) {
            foreach (['Authorization', 'Cookie', 'Proxy-Authorization'] as $name) {
                /** @var RequestInterface */
                $req = $req->withoutHeader($name);
            }
        }

        return $req->withUri($uri);
    }

    /**
     * @internal
     */
    protected function shouldRetry(
        RequestOptions $opts,
        int $retryCount,
        ?ResponseInterface $rsp
    ): bool {
        if ($retryCount >= ($opts->maxRetries ?? RequestOptions::DEFAULTS['maxRetries'])) {
            return false;
        }

        $shouldRetry = strtolower($rsp?->getHeaderLine('X-Should-Retry') ?? '');
        if (in_array($shouldRetry, ['true', 'false'], strict: true)) {
            return 'true' === $shouldRetry;
        }

        $code = $rsp?->getStatusCode();
        if (is_null($rsp) || 408 == $code || 409 == $code || 429 == $code || $code >= 500) {
            return true;
        }

        return false;
    }

    /**
     * @internal
     */
    protected function retryDelay(
        RequestOptions $opts,
        int $retryCount,
        ?ResponseInterface $rsp
    ): float {
        $header = $rsp?->getHeaderLine('Retry-After') ?? '';
        $date = \DateTimeImmutable::createFromFormat('D, d M Y H:i:s \G\M\T', $header, new \DateTimeZone('UTC'));
        $seconds = match (true) {
            is_numeric($header) => (float) $header,
            false !== $date => $date->getTimestamp() - microtime(true),
            default => -1.0,
        };
        if ($seconds >= 0 && $seconds <= 60) {
            return $seconds;
        }

        $scale = 2 ** $retryCount;
        $jitter = 1 - (0.25 * mt_rand() / mt_getrandmax());
        $naive = ($opts->initialRetryDelay ?? RequestOptions::DEFAULTS['initialRetryDelay']) * $scale * $jitter;

        return max(0.0, min($naive, $opts->maxRetryDelay ?? RequestOptions::DEFAULTS['maxRetryDelay']));
    }

    /**
     * @internal
     *
     * @param bool|int|float|string|resource|\Traversable<mixed,>|array<string,mixed>|null $data
     */
    protected function sendRequest(
        RequestOptions $opts,
        #[\SensitiveParameter]
        RequestInterface $req,
        #[\SensitiveParameter]
        mixed $data,
        int $retryCount,
        int $redirectCount,
    ): ResponseInterface {
        assert(null !== $opts->streamFactory && null !== $opts->transporter);

        /** @var RequestInterface */
        $req = $req->withHeader('X-Stainless-Retry-Count', strval($retryCount));
        $req = Util::withSetBody($opts->streamFactory, req: $req, body: $data);

        $streaming = Util::isStreamingRequest($req);
        $transporter = $streaming
            ? ($opts->streamingTransporter ?? $opts->transporter)
            : $opts->transporter;

        $received = null;
        $rsp = null;
        $err = null;

        try {
            $received = $transporter instanceof TimeoutHttpClient
                ? $transporter->send($req, timeout: $opts->timeout ?? RequestOptions::DEFAULTS['timeout'])
                : $transporter->sendRequest($req);

            // Some clients return before the body arrives. An error in the body counts as a connection error.
            /** @var ResponseInterface */
            $rsp = $streaming ? $received : $received->withBody($opts->streamFactory->createStream((string) $received->getBody()));
        } catch (ClientExceptionInterface|\RuntimeException $e) {
            // An own transporter can throw exceptions that are not about the connection.
            if (is_null($received) && !$e instanceof ClientExceptionInterface) {
                throw $e;
            }

            $err = $e;
        }

        $code = $rsp?->getStatusCode();

        if ($code >= 300 && $code < 400) {
            assert(!is_null($rsp));

            if ($redirectCount >= 20) {
                throw new APIConnectionException($req, message: 'Maximum redirects exceeded');
            }

            $req = $this->followRedirect($rsp, req: $req);

            return $this->sendRequest($opts, req: $req, data: $data, retryCount: $retryCount, redirectCount: ++$redirectCount);
        }

        if ($code >= 400 || is_null($rsp)) {
            if (!$this->shouldRetry($opts, retryCount: $retryCount, rsp: $rsp)) {
                // PSR-18 has no exception for a timeout. These are the messages of cURL, Guzzle and Symfony.
                throw match (true) {
                    !is_null($rsp) => APIStatusException::from(request: $req, response: $rsp),
                    1 === preg_match('/cURL error 28:|timed out|timeout reached|max duration/i', $err->getMessage()) => new APITimeoutException($req, previous: $err),
                    default => new APIConnectionException($req, previous: $err),
                };
            }

            $seconds = $this->retryDelay($opts, retryCount: $retryCount, rsp: $rsp);
            $floor = floor($seconds);
            time_nanosleep((int) $floor, nanoseconds: (int) (($seconds - $floor) * 10 ** 9));

            return $this->sendRequest($opts, req: $req, data: $data, retryCount: ++$retryCount, redirectCount: $redirectCount);
        }

        return $rsp;
    }
}
