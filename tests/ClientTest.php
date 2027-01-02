<?php

namespace Tests;

use Dodopayments\Clear;
use Dodopayments\Core\Conversion;
use Dodopayments\Core\Exceptions\APIConnectionException;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Exceptions\APIStatusException;
use Dodopayments\Core\Exceptions\APITimeoutException;
use Dodopayments\Core\Implementation\TimeoutHttpClient;
use Dodopayments\Core\Util;
use Dodopayments\Products\Product;
use Dodopayments\RequestOptions;
use GuzzleHttp\Psr7\PumpStream;
use Http\Client\Exception\TransferException;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Mock\Client;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Psr18Client;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\VarDumper\Cloner\VarCloner;
use Symfony\Component\VarDumper\Dumper\CliDumper;

/**
 * @internal
 *
 * @coversNothing
 */
class ClientTest extends TestCase
{
    public function testDefaultHeaders(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        $client->checkoutSessions->create(
            productCart: [['productID' => 'product_id', 'quantity' => 0]]
        );

        $this->assertNotFalse($requested = $transporter->getRequests()[0] ?? false);

        foreach (['accept', 'content-type'] as $header) {
            $sent = $requested->getHeaderLine($header);
            $this->assertNotEmpty($sent);
        }
    }

    public function testIdempotencyKeyForEachWrite(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        $client->request('post', 'things');
        $client->request('put', 'things');
        $client->request('get', 'things');

        [$post, $put, $get] = array_map(static fn (RequestInterface $r) => $r->getHeaderLine('X-Idempotency-Key'), $transporter->getRequests());
        $this->assertNotEmpty($post);
        $this->assertNotEmpty($put);
        $this->assertNotSame($post, $put);
        $this->assertSame('', $get);
    }

    public function testIdempotencyKeyIsKeptOnRetries(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(500)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        try {
            $client->request('post', 'things', options: ['maxRetries' => 1, 'initialRetryDelay' => 0.0]);
        } catch (APIStatusException) {
        }

        [$first, $second] = array_map(static fn (RequestInterface $r) => $r->getHeaderLine('X-Idempotency-Key'), $transporter->getRequests());
        $this->assertNotEmpty($first);
        $this->assertSame($first, $second);
    }

    public function testIdempotencyKeyOfTheCallerWins(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(500)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        foreach (['X-Idempotency-Key', 'x-idempotency-key'] as $name) {
            try {
                $client->request('post', 'things', options: ['maxRetries' => 1, 'initialRetryDelay' => 0.0, 'extraHeaders' => [$name => '0']]);
            } catch (APIStatusException) {
            }
        }

        $this->assertCount(4, $transporter->getRequests());
        foreach ($transporter->getRequests() as $request) {
            $this->assertSame(['0'], $request->getHeader('X-Idempotency-Key'));
        }
    }

    public function testPathParameterIsOneSegment(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        $client->request('get', ['things/%1$s/parts', '../a b?c#d%2e']);

        $this->assertSame('http://localhost/things/..%2Fa%20b%3Fc%23d%252e/parts', (string) $transporter->getRequests()[0]->getUri());
    }

    public function testPathParameterMustNameASegment(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        foreach (['', '.', '..'] as $value) {
            try {
                $client->request('get', ['things/%1$s', $value]);
                $this->fail('Expected an InvalidArgumentException.');
            } catch (\InvalidArgumentException) {
            }
        }

        $this->assertSame([], $transporter->getRequests());
    }

    public function testErrorCode(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(404)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        $answers = [
            '{"code":"NOT_FOUND","message":"no such product"}' => [['code' => 'NOT_FOUND', 'message' => 'no such product'], 'NOT_FOUND'],
            '{"error":"Unauthorized"}' => [['error' => 'Unauthorized'], null],
            '{"code":404}' => [['code' => 404], null],
            '{"code":null}' => [['code' => null], null],
            '["code"]' => [['code'], null],
            '"code"' => ['code', null],
            'Not found' => ['Not found', null],
            '' => ['', null],
        ];
        foreach ($answers as $json => [$body, $code]) {
            $transporter->setDefaultResponse($mockRsp->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream($json)));

            try {
                $client->request('get', 'things');
                $this->fail('Expected an error');
            } catch (APIStatusException $e) {
                $this->assertSame($body, $e->body);
                $this->assertSame($code, $e->errorCode);
            }
        }
    }

    public function testBodyThatIsNotJsonIsAnApiException(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        foreach (['', '<html></html>'] as $body) {
            $transporter->setDefaultResponse($mockRsp->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream($body)));

            try {
                $client->request('get', 'things')->parse();
                $this->fail('Expected an error');
            } catch (APIException $e) {
                $this->assertSame(200, $e->status);
                $this->assertSame($body, $e->body);
                $this->assertInstanceOf(\JsonException::class, $e->getPrevious());
            }
        }
    }

    public function testUnknownVariantOfAUnionCanBeRead(): void
    {
        $model = Product::fromArray(['price' => ['type' => 'unknown_variant']]);
        $read = static fn (): mixed => $model->price;

        $this->assertSame(['type' => 'unknown_variant'], $read());
    }

    public function testClearSendsNull(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        $client->subscriptions->update(
            'sub_Iuaq622bbmmfOGrVTqdXv',
            customerBusinessName: null
        );
        $client->subscriptions->update(
            'sub_Iuaq622bbmmfOGrVTqdXv',
            customerBusinessName: Clear::Field
        );

        [$omitted, $cleared] = array_map(static fn (RequestInterface $r) => Util::decodeJson((string) $r->getBody()), $transporter->getRequests());
        $this->assertIsArray($omitted);
        $this->assertIsArray($cleared);
        $this->assertArrayNotHasKey('customer_business_name', $omitted);
        $this->assertSame([...$omitted, 'customer_business_name' => null], $cleared);

        $this->assertSame(['a' => [['b' => null]]], Conversion::dump('mixed', value: ['a' => [['b' => Clear::Field]]]));
    }

    public function testDumpsDoNotShowCredentials(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(401)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            webhookKey: 'My Webhook Key',
            requestOptions: ['transporter' => $transporter],
        );

        $transporter->addResponse(Psr17FactoryDiscovery::findResponseFactory()->createResponse(204));
        $transporter->addResponse($mockRsp->withStatus(200)->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream('{"items":[]}')));
        $values = [$client, $client->request('get', 'things'), $client
            ->payments
            ->list()];
        foreach (['things', ['things/%1$s', '..']] as $path) {
            try {
                $client->request('get', $path);
            } catch (\Exception $e) {
                $values[] = $e;
            }
        }
        $this->assertCount(5, $values);

        foreach ($values as $value) {
            // Before PHP 8.2, a dump of an exception of PHP itself shows all arguments.
            if ($value instanceof \InvalidArgumentException && \PHP_VERSION_ID < 80200) {
                continue;
            }
            ob_start();
            var_dump($value);
            $dump = ob_get_clean().print_r($value, true).json_encode($value, JSON_PARTIAL_OUTPUT_ON_ERROR);
            $dump .= (new CliDumper)->dump((new VarCloner)->cloneVar($value), output: true);
            foreach (['My Bearer Token', 'My Webhook Key'] as $credential) {
                $this->assertStringNotContainsString($credential, $dump);
            }
        }
    }

    public function testTracesDoNotHoldTheRequest(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(401)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        if (\PHP_VERSION_ID < 80200) {
            $this->markTestSkipped('Before PHP 8.2, a trace always holds all arguments.');
        }
        ini_set('zend.exception_ignore_args', '0');
        // The second response is a redirect without a Location header.
        $transporter->addResponse($mockRsp);
        $transporter->addResponse($mockRsp->withStatus(307));

        foreach ([APIStatusException::class, APIConnectionException::class] as $class) {
            try {
                $client->request('get', 'things');
                $this->fail('Expected an exception.');
            } catch (APIException $e) {
                $this->assertInstanceOf($class, $e);
                foreach (array_merge(...array_column($e->getTrace(), 'args')) as $argument) {
                    $this->assertNotInstanceOf(RequestInterface::class, $argument);
                }
            }
        }
    }

    public function testRedirectToAnotherOriginDropsAuthorization(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        foreach (['http://localhost/moved', 'https://example.com/moved'] as $location) {
            $transporter->addResponse(Psr17FactoryDiscovery::findResponseFactory()->createResponse(307)->withHeader('Location', $location));
        }
        $client->request('get', 'things', options: ['extraHeaders' => ['Authorization' => 'Bearer xyz']]);

        [, $sameOrigin, $otherOrigin] = $transporter->getRequests();
        $this->assertSame('Bearer xyz', $sameOrigin->getHeaderLine('Authorization'));
        $this->assertSame('https://example.com/moved', (string) $otherOrigin->getUri());
        $this->assertFalse($otherOrigin->hasHeader('Authorization'));
    }

    public function testRetryDelay(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(503)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        $method = new \ReflectionMethod($client, 'retryDelay');
        $options = RequestOptions::with(initialRetryDelay: 0.5, maxRetryDelay: 8.0);
        $delay = static fn (string $retryAfter, int $retryCount) => $method->invoke($client, $options, $retryCount, $mockRsp->withHeader('Retry-After', $retryAfter));
        $date = static fn (int $seconds) => gmdate('D, d M Y H:i:s \G\M\T', time() + $seconds);

        $this->assertSame(0.0, $delay('0', 0));
        $this->assertSame(1.5, $delay('1.5', 0));
        $this->assertSame(60.0, $delay('60', 0));
        $this->assertEqualsWithDelta(30.0, $delay($date(30), 0), 5.0);

        foreach (['', '-1', '61', 'soon', $date(-5), $date(3600)] as $retryAfter) {
            foreach ([0.5, 1.0, 2.0, 4.0, 8.0, 8.0] as $retryCount => $max) {
                $seconds = $delay($retryAfter, $retryCount);
                $this->assertGreaterThanOrEqual($max * 0.75, $seconds);
                $this->assertLessThanOrEqual($max, $seconds);
            }
        }
    }

    public function testRetryWaitsAFractionOfASecond(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(503)
            ->withHeader('Content-Type', 'application/json')
            ->withHeader('Retry-After', '0.2')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        $start = hrtime(true);

        try {
            $client->request('get', 'things', options: ['maxRetries' => 1]);
        } catch (APIStatusException) {
        }

        $this->assertCount(2, $transporter->getRequests());
        $this->assertGreaterThanOrEqual(0.19, (hrtime(true) - $start) / 10 ** 9);
    }

    public function testShouldRetryHeader(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(503)
            ->withHeader('Content-Type', 'application/json')
            ->withHeader('X-Should-Retry', 'false')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        try {
            $client->request('get', 'things', options: ['maxRetries' => 1]);
        } catch (APIStatusException) {
        }

        $this->assertCount(1, $transporter->getRequests());
    }

    public function testConnectionErrorIsRetried(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        $transporter->addException(new TransferException('Connection reset by peer'));
        $client->request('post', 'things', options: ['maxRetries' => 1, 'initialRetryDelay' => 0.0]);

        $this->assertCount(2, $transporter->getRequests());
    }

    public function testErrorInTheBodyIsRetried(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        $body = new PumpStream(static fn () => throw new \RuntimeException('Connection reset by peer'));
        $transporter->addResponse($mockRsp->withBody($body));
        $client->request('get', 'things', options: ['maxRetries' => 1, 'initialRetryDelay' => 0.0]);

        $this->assertCount(2, $transporter->getRequests());
    }

    public function testOtherErrorOfTheTransporterIsPassedOn(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        $own = new class() implements ClientInterface {
            public int $calls = 0;

            public function sendRequest(RequestInterface $request): ResponseInterface
            {
                ++$this->calls;

                throw new \RuntimeException('The budget is used up');
            }
        };

        try {
            $client->request('get', 'things', options: ['transporter' => $own, 'maxRetries' => 1, 'initialRetryDelay' => 0.0]);
            $this->fail('Expected an exception.');
        } catch (\RuntimeException $e) {
            $this->assertSame('The budget is used up', $e->getMessage());
        }

        $this->assertSame(1, $own->calls);
    }

    public function testTimeoutHasItsOwnException(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        $messages = [
            'cURL error 28: Operation timed out after 300 milliseconds' => true,
            'Idle timeout reached for "http://localhost/things".' => true,
            'Max duration was reached for "http://localhost/things".' => true,
            'Connection reset by peer' => false,
        ];
        foreach ($messages as $message => $isTimeout) {
            $transporter->addException(new TransferException($message));

            try {
                $client->request('get', 'things', options: ['maxRetries' => 0]);
                $this->fail('Expected an exception.');
            } catch (APIConnectionException $e) {
                $this->assertSame($isTimeout, $e instanceof APITimeoutException);
                $this->assertSame($message, $e->getPrevious()?->getMessage());
            }
        }
    }

    public function testModelWithoutValuesIsJson(): void
    {
        $this->assertSame('{}', json_encode(new RequestOptions));
    }

    public function testRequestOptionsOfTheClientAreUsed(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(500)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter, 'maxRetries' => 0],
        );

        try {
            $client->checkoutSessions->create(
                productCart: [['productID' => 'product_id', 'quantity' => 0]]
            );
        } catch (APIStatusException) {
        }
        $this->assertCount(1, $transporter->getRequests());

        try {
            $client->checkoutSessions->create(
                productCart: [['productID' => 'product_id', 'quantity' => 0]],
                requestOptions: ['maxRetries' => 1, 'initialRetryDelay' => 0.0],
            );
        } catch (APIStatusException) {
        }
        $this->assertCount(3, $transporter->getRequests());
    }

    public function testTimeoutEndsTheRequest(): void
    {
        // The server accepts the connection and never answers.
        $server = stream_socket_server('tcp://127.0.0.1:0');
        $this->assertNotFalse($server);
        $url = 'http://'.stream_socket_get_name($server, remote: false);

        foreach ([null, new \GuzzleHttp\Client, new Psr18Client] as $httpClient) {
            $transporter = $httpClient ? new TimeoutHttpClient($httpClient) : null;
            $client = new \Dodopayments\Client(
                baseUrl: $url,
                bearerToken: 'My Bearer Token',
                requestOptions: ['transporter' => $transporter, 'timeout' => 0.2, 'maxRetries' => 0],
            );

            try {
                $client->request('get', 'things');
                $this->fail('Expected an exception.');
            } catch (APIConnectionException $e) {
                $this->assertInstanceOf(APITimeoutException::class, $e);
            }
        }
    }

    public function testTimeoutOfZeroIsNoLimit(): void
    {
        $sent = [];
        $symfony = new MockHttpClient(static function (string $method, string $url, array $options) use (&$sent) {
            $sent = $options;

            return new MockResponse;
        });
        $transporter = new TimeoutHttpClient(new Psr18Client($symfony));
        $transporter->send(Psr17FactoryDiscovery::findRequestFactory()->createRequest('GET', 'http://localhost'), timeout: 0);

        $this->assertEquals(0, $sent['max_duration']);
        $this->assertGreaterThanOrEqual(86400, $sent['timeout']);
    }

    public function testEnvironmentSelectsTheUrl(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        $urls = [
            'live_mode' => 'https://live.dodopayments.com',
            'test_mode' => 'https://test.dodopayments.com',
        ];
        foreach (array_keys($urls) as $environment) {
            (new \Dodopayments\Client(
                bearerToken: 'My Bearer Token',
                requestOptions: ['transporter' => $transporter],
                environment: $environment,
            ))->request('get', 'things');
        }
        $sent = array_map(static fn ($request) => (string) $request->getUri(), $transporter->getRequests());
        $this->assertSame(array_map(static fn ($url) => "{$url}/things", array_values($urls)), $sent);

        $this->expectException(\InvalidArgumentException::class);
        new \Dodopayments\Client(
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
            environment: 'wrong',
        );
    }

    public function testEnvironmentAndUrlVariableTogetherIsAnError(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        $saved = $_ENV['DODO_PAYMENTS_BASE_URL'] ?? null;
        $_ENV['DODO_PAYMENTS_BASE_URL'] = 'http://localhost';

        try {
            new \Dodopayments\Client(
                bearerToken: 'My Bearer Token',
                requestOptions: ['transporter' => $transporter],
                environment: 'live_mode',
            );
            $this->fail('Expected an InvalidArgumentException.');
        } catch (\InvalidArgumentException $e) {
            $this->assertStringContainsString('DODO_PAYMENTS_BASE_URL', $e->getMessage());
        } finally {
            if (null === $saved) {
                unset($_ENV['DODO_PAYMENTS_BASE_URL']);
            } else {
                $_ENV['DODO_PAYMENTS_BASE_URL'] = $saved;
            }
        }
    }

    public function testExtraParamsReplaceParamsOfTheSameName(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        $client->request('post', 'things', query: ['size' => 2, 'a' => 1], body: (object) ['name' => 'x', 'b' => 1], options: [
            'extraQueryParams' => ['size' => 5, 'c' => 2],
            'extraBodyParams' => ['name' => 'y', 'd' => ['e' => 1]],
        ]);

        $request = $transporter->getRequests()[0];
        $this->assertSame('size=5&a=1&c=2', $request->getUri()->getQuery());
        $this->assertSame('{"name":"y","b":1,"d":{"e":1}}', (string) $request->getBody());
    }

    public function testExtraQueryParamsAreSentOncePerPage(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([
                'items' => [[]],
            ], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Dodopayments\Client(
            baseUrl: 'http://localhost',
            bearerToken: 'My Bearer Token',
            requestOptions: ['transporter' => $transporter],
        );

        $page = $client->payments->list(
            requestOptions: ['extraQueryParams' => ['foo' => 'a']]
        );
        $transporter->addResponse($mockRsp->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream('{"items":[]}')));
        $page->getNextPage();

        $queries = array_map(static fn ($request) => $request->getUri()->getQuery(), $transporter->getRequests());
        $this->assertSame(['foo=a', 'foo=a&page_number=1'], $queries);
    }
}
