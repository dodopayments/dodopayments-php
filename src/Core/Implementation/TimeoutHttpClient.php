<?php

declare(strict_types=1);

namespace Dodopayments\Core\Implementation;

use Dodopayments\RequestOptions;
use GuzzleHttp\Client as GuzzleClient;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Symfony\Component\HttpClient\Psr18Client as SymfonyClient;

/**
 * @internal
 *
 * Sends a request with a time limit. PSR-18 has no option for it, so this class uses the
 * options of Guzzle and Symfony. Another client keeps its own limit.
 */
final class TimeoutHttpClient implements ClientInterface
{
    public function __construct(public readonly ClientInterface $inner) {}

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        return $this->send($request, timeout: RequestOptions::DEFAULTS['timeout']);
    }

    public function send(RequestInterface $request, float $timeout): ResponseInterface
    {
        if ($this->inner instanceof GuzzleClient) {
            return $this->inner->send($request, ['timeout' => $timeout, 'allow_redirects' => false, 'http_errors' => false]);
        }

        // Symfony has this method since 6.2.
        // @phpstan-ignore-next-line function.alreadyNarrowedType
        if ($this->inner instanceof SymfonyClient && method_exists($this->inner, 'withOptions')) {
            // 0 means no limit, but for Symfony only as max_duration. One day stands in for it as the idle timeout.
            return $this->inner->withOptions(['timeout' => $timeout ?: 86400, 'max_duration' => $timeout])->sendRequest($request);
        }

        return $this->inner->sendRequest($request);
    }
}
