<?php

namespace Tests\Services;

use Dodopayments\Client;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\LicenseKeys\LicenseKey;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class LicenseKeysTest extends TestCase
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
        $result = $this->client->licenseKeys->create(
            customerID: 'customer_id',
            key: 'key',
            productID: 'product_id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(LicenseKey::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = $this->client->licenseKeys->create(
            customerID: 'customer_id',
            key: 'key',
            productID: 'product_id',
            activationsLimit: 0,
            expiresAt: new \DateTimeImmutable('2019-12-27T18:11:19.117Z'),
            externalLicenseID: 'external_license_id',
            subscriptionID: 'subscription_id',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(LicenseKey::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = $this->client->licenseKeys->retrieve('lic_7namTC0VcgrnzrF3GTSwB');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(LicenseKey::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = $this->client->licenseKeys->update('lic_7namTC0VcgrnzrF3GTSwB');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(LicenseKey::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this->client->licenseKeys->list();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultPageNumberPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(LicenseKey::class, $item);
        }
    }
}
