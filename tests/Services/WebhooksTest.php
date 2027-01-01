<?php

namespace Tests\Services;

use Dodopayments\Client;
use Dodopayments\Core\Exceptions\WebhookException;
use Dodopayments\Core\Util;
use Dodopayments\CursorPagePagination;
use Dodopayments\WebhookEvents\WebhookEventType;
use Dodopayments\Webhooks\WebhookDetails;
use Dodopayments\Webhooks\WebhookGetSecretResponse;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use StandardWebhooks\Webhook;

/**
 * @internal
 */
#[CoversNothing]
final class WebhooksTest extends TestCase
{
    protected Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $testUrl = Util::getenv('TEST_API_BASE_URL') ?: 'http://127.0.0.1:4010';
        $client = new Client(bearerToken: 'My Bearer Token', baseUrl: $testUrl);

        $this->client = $client;
    }

    #[Test]
    public function testCreate(): void
    {
        $result = $this->client->webhooks->create(url: 'url');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(WebhookDetails::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = $this->client->webhooks->create(
            url: 'url',
            description: 'description',
            disabled: true,
            filterTypes: [WebhookEventType::PAYMENT_SUCCEEDED],
            headers: ['foo' => 'string'],
            idempotencyKey: 'idempotency_key',
            metadata: ['foo' => 'string'],
            rateLimit: 0,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(WebhookDetails::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = $this->client->webhooks->retrieve('whk_YdWqVEGKmSYKbsIyDxEab');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(WebhookDetails::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = $this->client->webhooks->update('whk_YdWqVEGKmSYKbsIyDxEab');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(WebhookDetails::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this->client->webhooks->list();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(CursorPagePagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(WebhookDetails::class, $item);
        }
    }

    #[Test]
    public function testDelete(): void
    {
        $result = $this->client->webhooks->delete('whk_YdWqVEGKmSYKbsIyDxEab');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testRetrieveSecret(): void
    {
        $result = $this->client->webhooks->retrieveSecret(
            'whk_YdWqVEGKmSYKbsIyDxEab'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(WebhookGetSecretResponse::class, $result);
    }

    #[Test]
    public function testUnsafeUnwrap(): void
    {
        $payload = '{"business_id":"business_id","data":{"abandoned_at":"2019-12-27T18:11:19.117Z","abandonment_reason":"payment_failed","brand_id":"brand_id","customer_id":"customer_id","payment_id":"payment_id","status":"abandoned","recovered_payment_id":"recovered_payment_id"},"timestamp":"2019-12-27T18:11:19.117Z","type":"abandoned_checkout.detected"}';
        $this->client->webhooks->unsafeUnwrap($payload);
        // unwrap successful if not error thrown, increment assertion count to avoid risky test warning
        $this->addToAssertionCount(1);
    }

    #[Test]
    public function testUnsafeUnwrapBadJson(): void
    {
        $this->expectException(WebhookException::class);

        $badPayload = 'not a json string';
        $this->client->webhooks->unsafeUnwrap($badPayload);
    }

    #[Test]
    public function testUnsafeUnwrapUnknownEvent(): void
    {
        $payload = ['type' => 'brand.new_event', 'business_id' => 'bus_1', 'timestamp' => '2026-01-02T03:04:05Z', 'data' => ['id' => 'obj_1']];
        $event = $this->client->webhooks->unsafeUnwrap(
            (string) json_encode($payload)
        );
        $this->assertStringEndsWith('\UnknownWebhookEvent', $event::class);
        $this->assertSame(['brand.new_event', 'bus_1', '2026-01-02T03:04:05+00:00'], [$event->type, $event->businessID, $event->timestamp?->format(DATE_ATOM)]);
        $this->assertSame($payload['data'], $event['data']);

        foreach (['type', 'business_id', 'timestamp'] as $i => $name) {
            $event = $this->client->webhooks->unsafeUnwrap(
                (string) json_encode(array_diff_key($payload, [$name => null]))
            );
            $this->assertStringEndsWith('\UnknownWebhookEvent', $event::class);
            $this->assertNull([$event->type, $event->businessID, $event->timestamp][$i]);
        }
    }

    #[Test]
    public function testUnwrapBadJson(): void
    {
        $this->expectException(WebhookException::class);

        $badPayload = 'not a json string';
        $secret = 'whsec_c2VjcmV0Cg==';
        $webhook = new Webhook($secret);
        $messageId = '1';
        $timestamp = time();
        $signature = $webhook->sign($messageId, $timestamp, $badPayload);

        /** @var array<string, list<string>> $headers */
        $headers = [
            'webhook-signature' => [$signature],
            'webhook-id' => [$messageId],
            'webhook-timestamp' => [(string) $timestamp],
        ];
        $this->client->webhooks->unwrap($badPayload, $headers, $secret);
    }

    #[Test]
    public function testUnwrapVectors(): void
    {
        /** @var array{key: string, payload: string, cases: list<array{name: string, timestamp_offset_seconds: int, headers: list<array{string, string}>, valid: bool, payload?: string, known_event?: bool}>} $vectors */
        $vectors = json_decode((string) file_get_contents(__DIR__.'/../webhook-vectors.json'), associative: true);
        $webhook = new Webhook($vectors['key']);

        foreach ($vectors['cases'] as $vector) {
            $payload = $vector['payload'] ?? $vectors['payload'];
            $timestamp = time() + $vector['timestamp_offset_seconds'];
            $signatures = [
                '{timestamp}' => (string) $timestamp,
                '{signature}' => $webhook->sign('msg_1', $timestamp, $payload),
                '{wrong_signature}' => $webhook->sign('msg_1', $timestamp, 'other'),
            ];

            $lists = [];
            foreach ($vector['headers'] as [$name, $value]) {
                $lists[$name][] = strtr($value, $signatures);
            }
            $strings = array_map(static fn (array $values) => implode(', ', $values), $lists);
            $server = ['REQUEST_TIME' => time(), 'argv' => []];
            foreach ($strings as $name => $value) {
                $server['HTTP_'.strtoupper(strtr($name, '-', '_'))] = $value;
            }

            foreach ([$lists, $strings, $server, new \ArrayIterator($lists)] as $headers) {
                try {
                    $event = $this->client->webhooks->unwrap(
                        $payload,
                        $headers,
                        $vectors['key']
                    );
                    $this->assertTrue($vector['valid'], $vector['name']);
                    $this->assertStringContainsString((string) $event->type, $payload, $vector['name']);
                    $this->assertSame($vector['known_event'] ?? true, !str_ends_with($event::class, '\UnknownWebhookEvent'), $vector['name']);
                } catch (WebhookException) {
                    $this->assertFalse($vector['valid'], $vector['name']);
                }
            }
        }
    }

    #[Test]
    public function testUnwrapLongSignatureHeader(): void
    {
        $payload = '{"business_id":"business_id","data":{"abandoned_at":"2019-12-27T18:11:19.117Z","abandonment_reason":"payment_failed","brand_id":"brand_id","customer_id":"customer_id","payment_id":"payment_id","status":"abandoned","recovered_payment_id":"recovered_payment_id"},"timestamp":"2019-12-27T18:11:19.117Z","type":"abandoned_checkout.detected"}';
        $secret = 'whsec_c2VjcmV0Cg==';
        $webhook = new Webhook($secret);
        $messageId = '1';
        $timestamp = time();
        $signature = $webhook->sign($messageId, $timestamp, $payload);

        /** @var array<string, list<string>> $headers */
        $headers = [
            'webhook-signature' => [$signature],
            'webhook-id' => [$messageId],
            'webhook-timestamp' => [(string) $timestamp],
        ];

        // PCRE keeps a pattern that it compiled with JIT, so JIT is off in a process of its own.
        $script = <<<'SCRIPT'
        [, $autoload, $service, $payload, $headers, $signature, $secret] = $argv;
        require $autoload;
        $headers = ['webhook-signature' => 'x'.str_repeat(' ', 200000).'x,'.$signature] + json_decode($headers, associative: true);
        $start = hrtime(true);
        (new ReflectionClass($service))->newInstanceWithoutConstructor()->unwrap($payload, $headers, $secret);
        echo (hrtime(true) - $start) / 1e9;
        SCRIPT;

        /** @var list<string> $arguments */
        $arguments = ['-d', 'pcre.jit=0', '-r', $script, '--', __DIR__.'/../../vendor/autoload.php', $this
            ->client
            ->webhooks::class, $payload, (string) json_encode($headers), $signature, 'whsec_c2VjcmV0Cg=='];
        exec(implode(' ', array_map(escapeshellarg(...), [PHP_BINARY, ...$arguments])), $output, $status);
        $this->assertSame(0, $status, implode(PHP_EOL, $output));
        // Linear time takes a few milliseconds.
        $this->assertLessThan(2, (float) implode('', $output));
    }

    #[Test]
    public function testUnwrapWithEmptyHeaderList(): void
    {
        $this->expectException(WebhookException::class);

        $payload = '{"business_id":"business_id","data":{"abandoned_at":"2019-12-27T18:11:19.117Z","abandonment_reason":"payment_failed","brand_id":"brand_id","customer_id":"customer_id","payment_id":"payment_id","status":"abandoned","recovered_payment_id":"recovered_payment_id"},"timestamp":"2019-12-27T18:11:19.117Z","type":"abandoned_checkout.detected"}';
        $secret = 'whsec_c2VjcmV0Cg==';
        $webhook = new Webhook($secret);
        $messageId = '1';
        $timestamp = time();
        $signature = $webhook->sign($messageId, $timestamp, $payload);

        /** @var array<string, list<string>> $headers */
        $headers = [
            'webhook-signature' => [$signature],
            'webhook-id' => [$messageId],
            'webhook-timestamp' => [(string) $timestamp],
        ];
        $this->client->webhooks->unwrap(
            $payload,
            ['webhook-id' => []] + $headers,
            'whsec_c2VjcmV0Cg=='
        );
    }

    #[Test]
    public function testUnwrapWithoutHeaders(): void
    {
        $this->expectException(WebhookException::class);

        $payload = '{"business_id":"business_id","data":{"abandoned_at":"2019-12-27T18:11:19.117Z","abandonment_reason":"payment_failed","brand_id":"brand_id","customer_id":"customer_id","payment_id":"payment_id","status":"abandoned","recovered_payment_id":"recovered_payment_id"},"timestamp":"2019-12-27T18:11:19.117Z","type":"abandoned_checkout.detected"}';
        $this->client->webhooks->unwrap($payload, secret: 'whsec_c2VjcmV0Cg==');
    }

    #[Test]
    public function testUnwrapWithEmptyHeaders(): void
    {
        $this->expectException(WebhookException::class);

        $payload = '{"business_id":"business_id","data":{"abandoned_at":"2019-12-27T18:11:19.117Z","abandonment_reason":"payment_failed","brand_id":"brand_id","customer_id":"customer_id","payment_id":"payment_id","status":"abandoned","recovered_payment_id":"recovered_payment_id"},"timestamp":"2019-12-27T18:11:19.117Z","type":"abandoned_checkout.detected"}';
        $this->client->webhooks->unwrap($payload, [], 'whsec_c2VjcmV0Cg==');
    }

    #[Test]
    public function testUnwrapWithoutKey(): void
    {
        $this->expectException(WebhookException::class);
        $this->expectExceptionMessage('Webhook key');

        $payload = '{"business_id":"business_id","data":{"abandoned_at":"2019-12-27T18:11:19.117Z","abandonment_reason":"payment_failed","brand_id":"brand_id","customer_id":"customer_id","payment_id":"payment_id","status":"abandoned","recovered_payment_id":"recovered_payment_id"},"timestamp":"2019-12-27T18:11:19.117Z","type":"abandoned_checkout.detected"}';
        $secret = 'whsec_c2VjcmV0Cg==';
        $webhook = new Webhook($secret);
        $messageId = '1';
        $timestamp = time();
        $signature = $webhook->sign($messageId, $timestamp, $payload);

        /** @var array<string, list<string>> $headers */
        $headers = [
            'webhook-signature' => [$signature],
            'webhook-id' => [$messageId],
            'webhook-timestamp' => [(string) $timestamp],
        ];
        $this->client->webhooks->unwrap($payload, $headers);
    }

    #[Test]
    public function testUnwrapWithEmptyKey(): void
    {
        $this->expectException(WebhookException::class);
        $this->expectExceptionMessage('Webhook key');

        $payload = '{"business_id":"business_id","data":{"abandoned_at":"2019-12-27T18:11:19.117Z","abandonment_reason":"payment_failed","brand_id":"brand_id","customer_id":"customer_id","payment_id":"payment_id","status":"abandoned","recovered_payment_id":"recovered_payment_id"},"timestamp":"2019-12-27T18:11:19.117Z","type":"abandoned_checkout.detected"}';
        $secret = 'whsec_c2VjcmV0Cg==';
        $webhook = new Webhook($secret);
        $messageId = '1';
        $timestamp = time();
        $signature = $webhook->sign($messageId, $timestamp, $payload);

        /** @var array<string, list<string>> $headers */
        $headers = [
            'webhook-signature' => [$signature],
            'webhook-id' => [$messageId],
            'webhook-timestamp' => [(string) $timestamp],
        ];
        $this->client->webhooks->unwrap($payload, $headers, '');
    }

    #[Test]
    public function testUnwrapWithPrefixOnlyKey(): void
    {
        $this->expectException(WebhookException::class);
        $this->expectExceptionMessage('Webhook key');

        $payload = '{"business_id":"business_id","data":{"abandoned_at":"2019-12-27T18:11:19.117Z","abandonment_reason":"payment_failed","brand_id":"brand_id","customer_id":"customer_id","payment_id":"payment_id","status":"abandoned","recovered_payment_id":"recovered_payment_id"},"timestamp":"2019-12-27T18:11:19.117Z","type":"abandoned_checkout.detected"}';
        $secret = 'whsec_c2VjcmV0Cg==';
        $webhook = new Webhook($secret);
        $messageId = '1';
        $timestamp = time();
        $signature = $webhook->sign($messageId, $timestamp, $payload);

        /** @var array<string, list<string>> $headers */
        $headers = [
            'webhook-signature' => [$signature],
            'webhook-id' => [$messageId],
            'webhook-timestamp' => [(string) $timestamp],
        ];
        $this->client->webhooks->unwrap($payload, $headers, 'whsec_');
    }

    #[Test]
    public function testUnwrapWithVerification(): void
    {
        $payload = '{"business_id":"business_id","data":{"abandoned_at":"2019-12-27T18:11:19.117Z","abandonment_reason":"payment_failed","brand_id":"brand_id","customer_id":"customer_id","payment_id":"payment_id","status":"abandoned","recovered_payment_id":"recovered_payment_id"},"timestamp":"2019-12-27T18:11:19.117Z","type":"abandoned_checkout.detected"}';
        $secret = 'whsec_c2VjcmV0Cg==';
        $webhook = new Webhook($secret);
        $messageId = '1';
        $timestamp = time();
        $signature = $webhook->sign($messageId, $timestamp, $payload);

        /** @var array<string, list<string>> $headers */
        $headers = [
            'webhook-signature' => [$signature],
            'webhook-id' => [$messageId],
            'webhook-timestamp' => [(string) $timestamp],
        ];
        $this->client->webhooks->unwrap($payload, $headers, $secret);
        // unwrap successful if not error thrown, increment assertion count to avoid risky test warning
        $this->addToAssertionCount(1);
    }

    #[Test]
    public function testUnwrapWrongKey(): void
    {
        $this->expectException(WebhookException::class);

        $payload = '{"business_id":"business_id","data":{"abandoned_at":"2019-12-27T18:11:19.117Z","abandonment_reason":"payment_failed","brand_id":"brand_id","customer_id":"customer_id","payment_id":"payment_id","status":"abandoned","recovered_payment_id":"recovered_payment_id"},"timestamp":"2019-12-27T18:11:19.117Z","type":"abandoned_checkout.detected"}';
        $secret = 'whsec_c2VjcmV0Cg==';
        $webhook = new Webhook($secret);
        $messageId = '1';
        $timestamp = time();
        $signature = $webhook->sign($messageId, $timestamp, $payload);

        /** @var array<string, list<string>> $headers */
        $headers = [
            'webhook-signature' => [$signature],
            'webhook-id' => [$messageId],
            'webhook-timestamp' => [(string) $timestamp],
        ];
        $wrongKey = 'whsec_aaaaaaaaaa';
        $this->client->webhooks->unwrap($payload, $headers, $wrongKey);
    }

    #[Test]
    public function testUnwrapBadSignature(): void
    {
        $this->expectException(WebhookException::class);

        $payload = '{"business_id":"business_id","data":{"abandoned_at":"2019-12-27T18:11:19.117Z","abandonment_reason":"payment_failed","brand_id":"brand_id","customer_id":"customer_id","payment_id":"payment_id","status":"abandoned","recovered_payment_id":"recovered_payment_id"},"timestamp":"2019-12-27T18:11:19.117Z","type":"abandoned_checkout.detected"}';
        $secret = 'whsec_c2VjcmV0Cg==';
        $webhook = new Webhook($secret);
        $messageId = '1';
        $timestamp = time();
        $badSig = $webhook->sign($messageId, $timestamp, 'some other payload');

        /** @var array<string, list<string>> $headers */
        $headers = [
            'webhook-signature' => [$badSig],
            'webhook-id' => [$messageId],
            'webhook-timestamp' => [(string) $timestamp],
        ];
        $this->client->webhooks->unwrap($payload, $headers, $secret);
    }

    #[Test]
    public function testUnwrapOldTimestamp(): void
    {
        $this->expectException(WebhookException::class);

        $payload = '{"business_id":"business_id","data":{"abandoned_at":"2019-12-27T18:11:19.117Z","abandonment_reason":"payment_failed","brand_id":"brand_id","customer_id":"customer_id","payment_id":"payment_id","status":"abandoned","recovered_payment_id":"recovered_payment_id"},"timestamp":"2019-12-27T18:11:19.117Z","type":"abandoned_checkout.detected"}';
        $secret = 'whsec_c2VjcmV0Cg==';
        $webhook = new Webhook($secret);
        $messageId = '1';
        $timestamp = time();
        $signature = $webhook->sign($messageId, $timestamp, $payload);

        /** @var array<string, list<string>> $headers */
        $headers = [
            'webhook-signature' => [$signature],
            'webhook-id' => [$messageId],
            'webhook-timestamp' => ['5'],
        ];
        $this->client->webhooks->unwrap($payload, $headers, $secret);
    }

    #[Test]
    public function testUnwrapWrongMessageID(): void
    {
        $this->expectException(WebhookException::class);

        $payload = '{"business_id":"business_id","data":{"abandoned_at":"2019-12-27T18:11:19.117Z","abandonment_reason":"payment_failed","brand_id":"brand_id","customer_id":"customer_id","payment_id":"payment_id","status":"abandoned","recovered_payment_id":"recovered_payment_id"},"timestamp":"2019-12-27T18:11:19.117Z","type":"abandoned_checkout.detected"}';
        $secret = 'whsec_c2VjcmV0Cg==';
        $webhook = new Webhook($secret);
        $messageId = '1';
        $timestamp = time();
        $signature = $webhook->sign($messageId, $timestamp, $payload);

        /** @var array<string, list<string>> $headers */
        $headers = [
            'webhook-signature' => [$signature],
            'webhook-id' => ['wrong'],
            'webhook-timestamp' => [(string) $timestamp],
        ];
        $this->client->webhooks->unwrap($payload, $headers, $secret);
    }
}
