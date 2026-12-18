<?php

namespace Tests\Services\Entitlements;

use Dodopayments\Client;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Entitlements\Grants\EntitlementGrant;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class GrantsTest extends TestCase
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
        $result = $this->client->entitlements->grants->create(
            'ent_jt7jcvI79Xh8eehqgWdcm',
            customerID: 'customer_id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(EntitlementGrant::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = $this->client->entitlements->grants->create(
            'ent_jt7jcvI79Xh8eehqgWdcm',
            customerID: 'customer_id',
            subscriptionID: 'subscription_id',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(EntitlementGrant::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = $this->client->entitlements->grants->update(
            'entg_w0ZCJZgNXuNDdMVzvja6p',
            id: 'ent_jt7jcvI79Xh8eehqgWdcm'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(EntitlementGrant::class, $result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        $result = $this->client->entitlements->grants->update(
            'entg_w0ZCJZgNXuNDdMVzvja6p',
            id: 'ent_jt7jcvI79Xh8eehqgWdcm',
            licenseKey: ['externalLicenseID' => 'external_license_id'],
            subscriptionID: 'subscription_id',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(EntitlementGrant::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this->client->entitlements->grants->list(
            'ent_jt7jcvI79Xh8eehqgWdcm'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultPageNumberPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(EntitlementGrant::class, $item);
        }
    }

    #[Test]
    public function testFulfillLicenseKey(): void
    {
        $result = $this->client->entitlements->grants->fulfillLicenseKey(
            'entg_w0ZCJZgNXuNDdMVzvja6p',
            key: 'key'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(EntitlementGrant::class, $result);
    }

    #[Test]
    public function testFulfillLicenseKeyWithOptionalParams(): void
    {
        $result = $this->client->entitlements->grants->fulfillLicenseKey(
            'entg_w0ZCJZgNXuNDdMVzvja6p',
            key: 'key',
            activationsLimit: 0,
            expiresAt: new \DateTimeImmutable('2019-12-27T18:11:19.117Z'),
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(EntitlementGrant::class, $result);
    }

    #[Test]
    public function testListAll(): void
    {
        $page = $this->client->entitlements->grants->listAll();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultPageNumberPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(EntitlementGrant::class, $item);
        }
    }

    #[Test]
    public function testRevoke(): void
    {
        $result = $this->client->entitlements->grants->revoke(
            'entg_w0ZCJZgNXuNDdMVzvja6p',
            id: 'ent_jt7jcvI79Xh8eehqgWdcm'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(EntitlementGrant::class, $result);
    }

    #[Test]
    public function testRevokeWithOptionalParams(): void
    {
        $result = $this->client->entitlements->grants->revoke(
            'entg_w0ZCJZgNXuNDdMVzvja6p',
            id: 'ent_jt7jcvI79Xh8eehqgWdcm'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(EntitlementGrant::class, $result);
    }
}
